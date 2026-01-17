<?php require_once 'includes/header.php'; ?>
<?php
require_once __DIR__ . '/../lib/sqlite.php';
$pdo = db();
$slug = $cat_slug ?? ($_GET['slug'] ?? '');
$cat = null;
if ($slug) {
  $st = $pdo->prepare('SELECT id, name, slug FROM categories WHERE slug = ?');
  $st->execute([$slug]);
  $cat = $st->fetch(PDO::FETCH_ASSOC);
}
if (!$cat) {
  http_response_code(404);
  echo '<section class="pt-24 pb-10"><div class="container mx-auto px-4">Catégorie introuvable.</div></section>';
  require_once 'includes/footer.php';
  return;
}
$items = $pdo->prepare('SELECT id, name, price, sizes, slug FROM products WHERE is_active = 1 AND category_id = ? ORDER BY id DESC');
$items->execute([(int)$cat['id']]);
$prods = $items->fetchAll(PDO::FETCH_ASSOC);
// preload thumbs
$thumbStmt = $pdo->prepare('SELECT image_url FROM products_images WHERE product_id = ? ORDER BY sort_order ASC, id ASC LIMIT 1');
function get_thumb($pid, $thumbStmt){ $thumbStmt->execute([(int)$pid]); return $thumbStmt->fetchColumn() ?: ''; }
?>
<section class="hero-section pt-24">
  <div class="container">
    <div class="hero-content">
      <h1 class="hero-title"><?= htmlspecialchars($cat['name']) ?></h1>
      <p class="hero-description">Découvrez notre collection de <?= htmlspecialchars($cat['name']) ?>.</p>
    </div>
  </div>
</section>

<section class="products-section">
  <div class="container">
    <div class="products-header">
      <div class="filters-left">
        <span class="products-count"><?= count($prods) ?> produit(s)</span>
      </div>
      <div class="view-options">
        <button class="view-btn active" aria-label="Vue grille">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="7" height="7"/>
            <rect x="14" y="3" width="7" height="7"/>
            <rect x="14" y="14" width="7" height="7"/>
            <rect x="3" y="14" width="7" height="7"/>
          </svg>
        </button>
      </div>
    </div>

    <div class="products-grid">
      <?php if (!$prods): ?>
        <div class="p-4 text-foreground/60 border border-border rounded-sm bg-background/60">Aucun produit dans cette catégorie.</div>
      <?php else: foreach ($prods as $p): $thumb=get_thumb($p['id'],$thumbStmt); ?>
        <div class="product-card">
          <div class="product-image">
            <a href="/detail-produit?slug=<?= htmlspecialchars($p['slug']) ?>">
              <?php if ($thumb): ?>
                <img src="<?= htmlspecialchars($thumb) ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy">
              <?php else: ?>
                <div class="w-full h-full flex items-center justify-center text-foreground/30 text-xs" style="height:220px;border:1px solid var(--border);">Aperçu</div>
              <?php endif; ?>
            </a>
          </div>
          <div class="product-info">
            <?php // product tags badges
              try { $tg = $pdo->prepare('SELECT t.name, t.color_bg, t.color_text FROM product_tags pt JOIN tags t ON t.id = pt.tag_id WHERE pt.product_id = ? ORDER BY t.is_system DESC, t.name ASC'); $tg->execute([(int)$p['id']]); $ptags = $tg->fetchAll(PDO::FETCH_ASSOC); } catch (Throwable $e) { $ptags = []; }
            ?>
            <?php if (!empty($ptags)): ?>
              <div class="flex flex-wrap gap-2 mb-1">
                <?php foreach ($ptags as $tg): ?>
                  <span class="text-xs" style="display:inline-block;padding:2px 6px;border-radius:4px;background:<?= htmlspecialchars($tg['color_bg']) ?>;color:<?= htmlspecialchars($tg['color_text']) ?>;">
                    <?= htmlspecialchars($tg['name']) ?>
                  </span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
            <h3 class="product-title"><a href="/detail-produit?slug=<?= htmlspecialchars($p['slug']) ?>"><?= htmlspecialchars($p['name']) ?></a></h3>
            <div class="product-price">
              <span class="price-current"><?= number_format((float)$p['price'], 2, ',', ' ') ?>€</span>
            </div>
          </div>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
