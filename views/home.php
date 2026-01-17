<?php require_once 'includes/header.php'; ?>
<?php
require_once __DIR__ . '/../lib/sqlite.php';
$pdo = db();

// Get banners from admin
$banners = $pdo->query("SELECT image_url, link_url, link_type, ref_id FROM banners ORDER BY sort_order ASC")->fetchAll(PDO::FETCH_ASSOC);

// Featured products (slots 1..3)
$featured = $pdo->query("SELECT fp.slot, p.id, p.name, p.price, (
  SELECT image_url FROM products_images WHERE product_id = p.id ORDER BY sort_order ASC, id ASC LIMIT 1
) AS thumb
FROM featured_products fp LEFT JOIN products p ON p.id = fp.product_id WHERE p.is_active = 1 ORDER BY fp.slot ASC")->fetchAll(PDO::FETCH_ASSOC);

// Get all categories with their products (max 8 per category)
$categories = $pdo->query("SELECT id, name, slug FROM categories ORDER BY sort_order ASC")->fetchAll(PDO::FETCH_ASSOC);

$categoryProducts = [];
foreach ($categories as $cat) {
  $stmt = $pdo->prepare("SELECT p.id, p.name, p.price, p.sizes, (
    SELECT image_url FROM products_images WHERE product_id = p.id ORDER BY sort_order ASC, id ASC LIMIT 1
  ) AS thumb FROM products p WHERE p.is_active = 1 AND p.category_id = ? ORDER BY p.id DESC LIMIT 8");
  $stmt->execute([$cat['id']]);
  $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
  if ($products) {
    // Load tags for each product
    foreach ($products as &$prod) {
      $tg = $pdo->prepare('SELECT t.name, t.color_bg, t.color_text FROM product_tags pt JOIN tags t ON t.id = pt.tag_id WHERE pt.product_id = ? ORDER BY t.is_system DESC, t.name ASC');
      $tg->execute([(int)$prod['id']]);
      $prod['tags'] = $tg->fetchAll(PDO::FETCH_ASSOC);
    }
    unset($prod);
    $categoryProducts[$cat['id']] = ['category' => $cat, 'products' => $products];
  }
}
?>

<!-- Banner carousel -->
<!-- <section class="pt-24 pb-6" aria-label="Bannières">
  <div class="container mx-auto px-4">
    <div class="relative overflow-hidden rounded-sm border border-border">
      <div id="bnr-track" class="flex transition-transform duration-500" role="list">
        <?php if (!empty($banners)): ?>
          <?php foreach ($banners as $banner): ?>
            <img src="<?= htmlspecialchars($banner['image_url']) ?>" class="w-full h-56 md:h-72 lg:h-80 object-cover flex-shrink-0" alt="Bannière" loading="lazy" />
          <?php endforeach; ?>
        <?php else: ?>
          <img src="/images/enssemble.jpg" class="w-full h-56 md:h-72 lg:h-80 object-cover flex-shrink-0" alt="Bannière 1" loading="lazy" />
          <img src="/images/abaya.jpg" class="w-full h-56 md:h-72 lg:h-80 object-cover flex-shrink-0" alt="Bannière 2" loading="lazy" />
          <img src="/images/pagne.jpg" class="w-full h-56 md:h-72 lg:h-80 object-cover flex-shrink-0" alt="Bannière 3" loading="lazy" />
        <?php endif; ?>
      </div>
      <button id="bnr-prev" class="absolute left-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 text-white">‹</button>
      <button id="bnr-next" class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 text-white">›</button>
    </div>
  </div>
</section> -->




<!-- Section: HERO -->
<section class="hero relative min-h-screen flex items-center justify-center overflow-hidden gradient-hero">

<div class="absolute inset-0 overflow-hidden" bis_skin_checked=1>

<div class="absolute top-20 left-10 w-64 h-64 bg-gold/5 rounded-full blur-3xl" bis_skin_checked=1>
            </div>

<div class="absolute bottom-20 right-10 w-80 h-80 bg-terracotta/5 rounded-full blur-3xl" bis_skin_checked=1>
            </div>

<div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-burgundy/3 rounded-full blur-3xl" bis_skin_checked=1>
            </div>
        </div>

<div class="container mx-auto px-4 pt-24 pb-16 relative z-10" bis_skin_checked=1>

<div class="grid lg:grid-cols-2 gap-12 items-center" bis_skin_checked=1>

<div class="text-center lg:text-left" style=opacity:1;transform:none bis_skin_checked=1>
                    <span class="inline-block font-body text-xs tracking-[0.3em] uppercase text-gold mb-4" style=opacity:1>Collection 2024</span>
                    <h1 class="font-display text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-medium leading-tight text-foreground mb-6">Explore ta mode <span class="text-terracotta italic">féminine</span> <br class="hidden md:block">africaine &amp; moderne</h1>
                    <p class="font-body text-lg text-muted-foreground max-w-lg mx-auto lg:mx-0 mb-8">Découvrez notre sélection exclusive d'abayas élégantes, robes en pagne et ensembles coordonnés qui célèbrent la beauté et l'héritage africain.<div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start" bis_skin_checked=1>
                        <button class="inline-flex items-center justify-center gap-2 whitespace-nowrap ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 font-body bg-foreground text-background hover:bg-foreground/90 rounded-none tracking-widest uppercase text-xs font-semibold py-4 shadow-medium hover:shadow-lg transition-all duration-300 h-14 px-10">Découvrir la collection<svg xmlns=http://www.w3.org/2000/svg width=24 height=24 viewBox="0 0 24 24" fill=none stroke=currentColor stroke-width=2 stroke-linecap=round stroke-linejoin=round class="lucide lucide-arrow-right w-4 h-4 ml-2">
                            <path d="M5 12h14">
                        </path>
                        <path d="m12 5 7 7-7 7">
                    </path>
                </svg>
            </button>
            <button class="inline-flex items-center justify-center gap-2 whitespace-nowrap ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg]:size-4 [&amp;_svg]:shrink-0 font-body bg-transparent border-2 border-foreground/30 text-foreground hover:border-foreground hover:bg-foreground/5 rounded-none tracking-widest uppercase text-xs font-semibold py-4 transition-all duration-300 h-14 px-10">Nos univers</button>
        </div>
    </div>

<div class="relative h-[500px] lg:h-[600px]" bis_skin_checked=1>

<div class="absolute left-0 top-0 w-48 md:w-56 lg:w-64 h-72 md:h-80 lg:h-96 rounded-sm overflow-hidden shadow-medium z-20" style=opacity:1;transform:none bis_skin_checked=1>
            <img src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="1024" height="1024">
            <rect fill-opacity="0"/>
        </svg>' alt="Abaya élégante avec broderies dorées" class="w-full h-full object-cover" style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-5)!important;background-size:cover!important;background-origin:content-box!important;background-repeat:no-repeat!important">
    </div>

<div class="absolute left-1/2 -translate-x-1/2 top-12 w-56 md:w-64 lg:w-72 h-80 md:h-96 lg:h-[420px] rounded-sm overflow-hidden shadow-medium z-30 border-4 border-background" style=opacity:1;transform:none bis_skin_checked=1>
        <img src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="1024" height="1024">
        <rect fill-opacity="0"/>
    </svg>' alt="Robe en pagne wax colorée" class="w-full h-full object-cover" style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-6)!important;background-size:cover!important;background-origin:content-box!important;background-repeat:no-repeat!important">
</div>

<div class="absolute right-0 top-24 w-48 md:w-56 lg:w-64 h-72 md:h-80 lg:h-96 rounded-sm overflow-hidden shadow-medium z-10" style=opacity:1;transform:none bis_skin_checked=1>
    <img src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="1024" height="1024">
    <rect fill-opacity="0"/>
</svg>' alt="Ensemble coordonné wax bordeaux et or" class="w-full h-full object-cover" style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-7)!important;background-size:cover!important;background-origin:content-box!important;background-repeat:no-repeat!important">
</div>

<div class="absolute -bottom-4 left-1/4 w-24 h-24 border-2 border-gold/30 rounded-full" style=opacity:1;transform:none bis_skin_checked=1>
</div>
</div>
</div>

<div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center" style=opacity:1 bis_skin_checked=1>
    <span class="font-body text-xs tracking-wider uppercase text-muted-foreground mb-2">Défiler</span>

<div class="w-px h-12 bg-gradient-to-b from-gold to-transparent" style=transform:translateY(0.196759px) bis_skin_checked=1>
    </div>
</div>
</div>
</section>

<!-- Featured Section -->
<?php if ($featured): ?>
<section class="pb-6">
  <div class="container mx-auto px-4">
    <h2 class="font-display text-2xl text-foreground mb-4 flex items-center gap-2">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15 8.5 22 9.3 17 14 18.5 21 12 17.8 5.5 21 7 14 2 9.3 9 8.5 12 2"/></svg>
      <span>Produits phares</span>
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <?php foreach ($featured as $fp): ?>
        <a href="/detail-produit?id=<?= (int)$fp['id'] ?>" class="group border border-border rounded-sm bg-background/60 hover:bg-background/80 transition-colors overflow-hidden">
          <div class="aspect-square bg-card border-b border-border overflow-hidden relative">
            <div class="absolute left-2 top-2 z-10 px-2 py-0.5 rounded-sm bg-foreground text-background text-xs">N°<?= (int)$fp['slot'] ?></div>
            <?php if (!empty($fp['thumb'])): ?>
              <img src="<?= htmlspecialchars($fp['thumb']) ?>" alt="<?= htmlspecialchars($fp['name']) ?>" class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-200" loading="lazy" />
            <?php else: ?>
              <div class="w-full h-full flex items-center justify-center text-foreground/30 text-xs">Aperçu</div>
            <?php endif; ?>
          </div>
          <div class="p-3">
            <div class="font-medium text-foreground truncate"><?= htmlspecialchars($fp['name']) ?></div>
            <div class="text-sm text-foreground/80 mt-0.5"><?= number_format((float)$fp['price'], 2, ',', ' ') ?> €</div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Dynamic Category Sections -->
<?php 
$bgClass = 'bg-background';
foreach ($categoryProducts as $catId => $data): 
  $category = $data['category'];
  $products = $data['products'];
  $nextBg = ($bgClass === 'bg-background') ? 'bg-cream-dark' : 'bg-background';
?>
<section class="py-16 <?= $bgClass ?>">
  <div class="container mx-auto px-4">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-10">
      <div>
        <span class="inline-block font-body text-xs tracking-[0.3em] uppercase text-gold mb-2">Collection</span>
        <h2 class="font-display text-3xl md:text-4xl font-medium text-foreground"><?= htmlspecialchars($category['name']) ?></h2>
      </div>
      <a href="/collection/<?= htmlspecialchars($category['slug']) ?>">
        <button class="inline-flex items-center justify-center gap-2 whitespace-nowrap ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0 font-body bg-transparent border border-foreground/20 text-foreground hover:bg-foreground hover:text-background rounded-none tracking-widest uppercase text-xs font-medium transition-all duration-500 h-9 px-3 mt-4 md:mt-0 group">
          Voir plus
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 ml-2 transition-transform group-hover:translate-x-1">
            <path d="M5 12h14"></path>
            <path d="m12 5 7 7-7 7"></path>
          </svg>
        </button>
      </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 lg:gap-6">
      <?php foreach ($products as $product): ?>
        <article class="group">
          <div class="bg-card rounded-sm overflow-hidden shadow-soft hover:shadow-medium transition-shadow duration-500">
            <div class="relative h-48 lg:h-56 overflow-hidden">
              <a href="/detail-produit?id=<?= (int)$product['id'] ?>" class="block w-full h-full">
                <?php if (!empty($product['thumb'])): ?>
                  <img src="<?= htmlspecialchars($product['thumb']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy" />
                <?php else: ?>
                  <div class="w-full h-full flex items-center justify-center text-foreground/30 text-xs bg-background/50">Aperçu</div>
                <?php endif; ?>
              </a>
              <?php if (!empty($product['tags'])): ?>
                <div class="absolute top-2 left-2 flex flex-col gap-1">
                  <?php foreach (array_slice($product['tags'], 0, 2) as $tag): ?>
                    <span class="inline-block text-xs font-medium px-2 py-1 rounded-sm" style="background:<?= htmlspecialchars($tag['color_bg']) ?>;color:<?= htmlspecialchars($tag['color_text']) ?>;">
                      <?= htmlspecialchars($tag['name']) ?>
                    </span>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
            <div class="p-3 lg:p-4">
              <a href="/detail-produit?id=<?= (int)$product['id'] ?>">
                <h3 class="font-display text-sm lg:text-base font-medium text-foreground line-clamp-1 group-hover:text-terracotta transition-colors"><?= htmlspecialchars($product['name']) ?></h3>
              </a>
              <div class="flex items-center gap-2 mt-2">
                <span class="font-display text-lg font-semibold text-foreground"><?= number_format((float)$product['price'], 2, ',', ' ') ?>€</span>
              </div>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php 
  $bgClass = $nextBg;
endforeach; 
?>

<script>
// Simple banner carousel
(function(){
  var track = document.getElementById('bnr-track'); if(!track) return;
  var idx = 0; var slides = track.children; var count = slides.length;
  function update(){ track.style.transform = 'translateX(' + (-idx*100) + '%)'; }
  document.getElementById('bnr-prev').addEventListener('click', function(){ idx = Math.max(0, idx-1); update(); });
  document.getElementById('bnr-next').addEventListener('click', function(){ idx = Math.min(count-1, idx+1); update(); });
  setInterval(function(){ idx = (idx+1)%count; update(); }, 5000);
})();
</script>

<?php require_once 'includes/footer.php'; ?>
