<?php require_once 'includes/header.php'; ?>
<?php
// Dynamic product detail by id, fallback to static demo
require_once __DIR__ . '/../lib/sqlite.php';
$pdo = db();
$prod = null; $gallery = [];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
if ($id > 0 || $slug !== '') {
  if ($id > 0) {
    $st = $pdo->prepare('SELECT p.id, p.name, p.slug, p.price, p.description, p.sizes, p.stock, p.is_active, p.made_to_order, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.id = ?');
    $st->execute([$id]);
  } else {
    $st = $pdo->prepare('SELECT p.id, p.name, p.slug, p.price, p.description, p.sizes, p.stock, p.is_active, p.made_to_order, p.has_sizes, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.slug = ?');
    $st->execute([$slug]);
  }
  $prod = $st->fetch(PDO::FETCH_ASSOC) ?: null;
  if ($prod) {
    // Redirect id -> slug to canonical URL
    if ($id > 0) {
      $canon = '/detail-produit?slug=' . urlencode($prod['slug']);
      if (!headers_sent()) {
        header('Location: ' . $canon, true, 302);
        exit;
      } else {
        echo '<script>window.location.href='.json_encode($canon).';</script>';
      }
    }
    $gid = (int)$prod['id'];
    $gi = $pdo->prepare('SELECT image_url FROM products_images WHERE product_id = ? ORDER BY sort_order ASC, id ASC');
    $gi->execute([$gid]);
    $gallery = $gi->fetchAll(PDO::FETCH_COLUMN);
  }
}
?>

<!-- Section: Hero -->
<section class="hero-section pt-24">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title"><?= $prod ? htmlspecialchars($prod['name']) : 'Produit' ?></h1>
            <p class="hero-description">
                <?= $prod ? htmlspecialchars($prod['description']) : 'Chargement...' ?>
            </p>
        </div>
    </div>
</section>

<!-- Section: Détail produit -->
<section class="product-detail-section">
    <div class="container">
        <?php if ($prod): ?>
        <div class="product-detail-grid">
            <!-- Galerie -->
            <div class="product-gallery">
                <style>.product-image-main{position:relative}.product-image-main .dp-prev,.product-image-main .dp-next{position:absolute;top:50%;transform:translateY(-50%);background:rgba(0,0,0,.4);color:#fff;border:none;width:32px;height:32px;border-radius:16px;display:flex;align-items:center;justify-content:center;cursor:pointer}.product-image-main .dp-prev{left:8px}.product-image-main .dp-next{right:8px}.product-thumbs{display:flex;gap:8px;margin-top:8px}.product-thumbs img{width:64px;height:64px;object-fit:cover;border:1px solid #e5e5e5;border-radius:4px;cursor:pointer}</style>
                <div class="product-image-main">
                    <img id="dp-main" src="<?= !empty($gallery) ? htmlspecialchars($gallery[0]) : '/images/enssemble.jpg' ?>" alt="<?= $prod ? htmlspecialchars($prod['name']) : 'Produit' ?>" loading="eager">
                    <button class="dp-prev" aria-label="Précédent">‹</button>
                    <button class="dp-next" aria-label="Suivant">›</button>
                </div>
                <div class="product-thumbs">
                    <?php if (!empty($gallery)): ?>
                        <?php foreach ($gallery as $img): ?>
                            <img class="dp-thumb" src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($prod['name']) ?>">
                        <?php endforeach; ?>
                    <?php else: ?>
                        <img class="dp-thumb" src="/images/enssemble.jpg" alt="v1">
                        <img class="dp-thumb" src="/images/abaya.jpg" alt="v2">
                        <img class="dp-thumb" src="/images/pagne.jpg" alt="v3">
                    <?php endif; ?>
                </div>
            </div>

            <!-- Infos produit -->
            <div class="product-info">
                <div class="flex items-start justify-between gap-3">
                  <h2 class="product-title">
                    <?= htmlspecialchars($prod['name']) ?>
                    <?php if ((int)($prod['is_active'] ?? 1) !== 1): ?>
                    <span class="badge" style="margin-left:8px;background:#EEE;color:#666;border:1px solid #DDD;border-radius:4px;padding:2px 6px;font-size:12px;">Inactif</span>
                    <?php endif; ?>
                </h2>
                <?php // show product tags badges
                  $tags = [];
                  try { $stt = $pdo->prepare('SELECT t.name, t.color_bg, t.color_text FROM product_tags pt JOIN tags t ON t.id = pt.tag_id WHERE pt.product_id = ? ORDER BY t.is_system DESC, t.name ASC'); $stt->execute([(int)$prod['id']]); $tags = $stt->fetchAll(PDO::FETCH_ASSOC); } catch (Throwable $e) {}
                ?>
                <?php if ($tags): ?>
                  <div class="flex flex-wrap gap-2 mt-1">
                    <?php foreach ($tags as $tg): ?>
                      <span class="text-xs" style="display:inline-block;padding:2px 6px;border-radius:4px;background:<?= htmlspecialchars($tg['color_bg']) ?>;color:<?= htmlspecialchars($tg['color_text']) ?>;">
                        <?= htmlspecialchars($tg['name']) ?>
                      </span>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
               </div>

                <div class="product-meta">
                    <div class="product-rating">
                        <div class="stars">
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star">★</span>
                        </div>
                        <span class="rating-count">(54 avis)</span>
                    </div>
                    <div class="product-price">
                        <span class="price-current"><?= number_format((float)$prod['price'], 2, ',', ' ') ?>€</span>
                        <?php $stock=(int)($prod['stock'] ?? 0); $stockLabel = $stock<=0? 'Indisponible' : ($stock<5? 'Stock faible' : 'En stock'); ?>
                        <span class="stock-state" style="margin-left:8px;font-size:12px;color:<?= $stock<=0? '#b91c1c':($stock<5?'#a16207':'#166534') ?>;">
                           <?= $stockLabel ?>
                        </span>
                        
                    </div>
                </div>

               <?php $isMTO = (int)($prod['made_to_order'] ?? 0) === 1; $hasSizes = (int)($prod['has_sizes'] ?? 0) === 1; ?>
               <?php if (!$isMTO): ?>
                <form class="product-form" action="/add-to-cart" method="POST">
                    <input type="hidden" name="product_id" value="<?= (int)$prod['id'] ?>">
                    <?php if ($hasSizes): ?>
                      <?php 
                        $sizes = $pdo->prepare('SELECT s.id, s.name, ps.stock FROM product_size_stock ps JOIN sizes s ON s.id = ps.size_id WHERE ps.product_id = ? AND s.active=1 ORDER BY s.sort_order ASC, s.name ASC');
                        $sizes->execute([(int)$prod['id']]);
                        $rows = $sizes->fetchAll(PDO::FETCH_ASSOC);
                      ?>
                      <?php if ($rows): ?>
                        <div class="mt-3">
                          <label class="block text-sm mb-1">Taille</label>
                          <div class="flex flex-wrap gap-2">
                            <?php foreach ($rows as $r): $disabled = ((int)$r['stock'] <= 0); ?>
                              <label class="inline-flex items-center gap-1">
                                <input type="radio" name="size_id" value="<?= (int)$r['id'] ?>" <?= $disabled ? 'disabled' : 'required' ?> />
                                <span class="px-2 py-1 border rounded-sm <?= $disabled ? 'opacity-50' : '' ?>"><?= htmlspecialchars($r['name']) ?><?= $disabled ? ' (épuisé)' : '' ?></span>
                              </label>
                            <?php endforeach; ?>
                          </div>
                        </div>
                      <?php endif; ?>
                    <?php endif; ?>
                    <input type="hidden" name="product_name" value="<?= htmlspecialchars($prod['name']) ?>">
                    <input type="hidden" name="price" value="<?= (float)$prod['price'] ?>">
                    <input type="hidden" name="return_to" value="/detail-produit?id=<?= (int)$prod['id'] ?>">
                    <div class="mt-3">
                        <label for="qty">Quantité</label>
                        <select id="qty" name="qty" class="border border-border rounded-sm bg-background p-2">
                            <option>1</option>
                            <option>2</option>
                            <option>3</option>
                            <option>4</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Ajouter au panier</button>
                    <button type="button" class="btn btn-secondary" disabled>Ajouter à la liste de souhaits</button>
                </form>
               <?php else: ?>
                 <?php
                   // Build WhatsApp contact link if a number is configured in settings, fallback to contact page
                   try {
                     require_once __DIR__ . '/../lib/sqlite.php';
                     $pdo_set = db();
                     $waNumber = $pdo_set->query("SELECT value FROM settings WHERE key='whatsapp_number'")->fetchColumn();
                   } catch (Throwable $e) { $waNumber = null; }
                   $waText = rawurlencode('Commande sur mesure : ' . ($prod['name'] ?? '')); 
                   if ($waNumber) {
                     $contactHref = 'https://wa.me/' . preg_replace('/\D+/', '', $waNumber) . '?text=' . $waText;
                   } else {
                     $contactHref = '/contact?subject=Commande%20sur%20mesure%20:%20' . urlencode($prod['name'] ?? '');
                   }
                 ?>
                 <div class="mt-4 mb-4">
                   <a href="<?= htmlspecialchars($contactHref) ?>" rel="nofollow noopener" target="_blank" class="btn btn-primary">Contacter le créateur</a>
                 </div>
               <?php endif; ?>

                <div class="product-description">
                    <h3>Description</h3>
                    <p><?= nl2br(htmlspecialchars($prod['description'] ?? '')) ?></p>
                </div>
            </div>
        </div>

        <!-- Produits liés -->
        <div class="related-products">
            <h3 class="section-title">Vous aimerez aussi</h3>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-image">
                        <a href="/detail-produit"><img src="../images/abaya.jpg" alt="Abaya Moderne Sahara" loading="lazy"></a>
                        <div class="product-badges">
                            <span class="badge badge-new">BEST-SELLER</span>
                        </div>
                    </div>
                    <div class="product-info">
                        <h4 class="product-title"><a href="/detail-produit">Abaya Moderne Sahara</a></h4>
                        <div class="product-price">
                            <span class="price-current">189€</span>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <a href="/detail-produit"><img src="../images/pagne.jpg" alt="Robe Pagne Kente Gold" loading="lazy"></a>
                        <div class="product-badges">
                            <span class="badge badge-new">NOUVEAU</span>
                        </div>
                    </div>
                    <div class="product-info">
                        <h4 class="product-title"><a href="/detail-produit">Robe Pagne Kente Gold</a></h4>
                        <div class="product-price">
                            <span class="price-current">165€</span>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <a href="/detail-produit"><img src="../images/enssemble.jpg" alt="Ensemble Classique Ébène" loading="lazy"></a>
                    </div>
                    <div class="product-info">
                        <h4 class="product-title"><a href="/detail-produit">Ensemble Classique Ébène</a></h4>
                        <div class="product-price">
                            <span class="price-current">179€</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php else: ?>
<!-- Produit non trouvé -->
<section class="pt-24 pb-10">
  <div class="container mx-auto px-4">
    <div class="text-center">
      <h2 class="font-display text-2xl text-foreground mb-4">Produit non trouvé</h2>
      <p class="text-foreground/60 mb-6">Désolé, le produit que vous recherchez n'existe pas.</p>
      <a href="/" class="px-4 py-2 rounded-sm bg-foreground text-background font-semibold">Retour à l'accueil</a>
    </div>
  </div>
</section>
<?php endif; ?>

<script>
// Carousel for detail produit (dynamic/public)
(function(){
  var main=document.getElementById('dp-main');
  var thumbs=Array.from(document.querySelectorAll('.dp-thumb'));
  var images=thumbs.map(t=>t.src);
  var idx=0;
  function show(i){ if(i<0||i>=images.length)return; idx=i; main.src=images[idx]; }
  thumbs.forEach((t,i)=>t.addEventListener('click',()=>show(i)));
  var prev=document.querySelector('.dp-prev'); var next=document.querySelector('.dp-next');
  if(prev) prev.addEventListener('click',()=>show(Math.max(0,idx-1)));
  if(next) next.addEventListener('click',()=>show(Math.min(images.length-1,idx+1)));
  document.addEventListener('keydown',function(e){ if(e.key==='ArrowLeft') show(Math.max(0,idx-1)); if(e.key==='ArrowRight') show(Math.min(images.length-1,idx+1)); });
})();
</script>
<script type="application/ld+json">
<?php
  $imagesLd = array_values(array_map(function($u){ return $u; }, $gallery ?? []));
  $availability = ($stock ?? 0) > 0 ? 'http://schema.org/InStock' : 'http://schema.org/OutOfStock';
  $ld = [
    '@context'=>'https://schema.org/',
    '@type'=>'Product',
    'name'=>$prod['name'] ?? '',
    'image'=>$imagesLd,
    'description'=>substr($prod['description'] ?? '', 0, 300),
    'offers'=>[
      '@type'=>'Offer',
      'priceCurrency'=>'EUR',
      'price'=> (string)($prod['price'] ?? '0'),
      'availability'=>$availability,
      'url'=> 'https://'.($_SERVER['HTTP_HOST'] ?? 'localhost').'/detail-produit?id='.(int)($prod['id'] ?? 0)
    ]
  ];
  echo json_encode($ld, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
?>
</script>
<?php require_once 'includes/footer.php'; ?>
