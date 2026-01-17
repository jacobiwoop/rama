<?php
require_once __DIR__ . '/../lib/sqlite.php';
$pdo = db();
$cfg = file_exists(__DIR__.'/../config.php') ? include __DIR__.'/../config.php' : [];
$ADMIN_PATH = $cfg['admin_path'] ?? '/tower-mediaforester';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id<=0) { http_response_code(400); echo '<section class="pt-24 pb-10"><div class="container mx-auto px-4">ID produit manquant.</div></section>'; return; }

$stmt = $pdo->prepare('SELECT p.id, p.name, p.slug, p.price, p.description, p.stock, p.is_active, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.id = ?');
$stmt->execute([$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$p) { http_response_code(404); echo '<section class="pt-24 pb-10"><div class="container mx-auto px-4">Produit introuvable.</div></section>'; return; }
$imgs = $pdo->prepare('SELECT image_url FROM products_images WHERE product_id = ? ORDER BY sort_order ASC, id ASC');
$imgs->execute([$id]);
$images = $imgs->fetchAll(PDO::FETCH_COLUMN);
$main = $images[0] ?? null;
?>

<section class="pt-24 pb-10">
  <div class="container mx-auto px-4">
    <div class="flex items-center justify-between mb-5">
      <h2 class="font-display text-2xl text-foreground flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
        <span>Aperçu produit</span>
      </h2>
      <a href="<?= htmlspecialchars($ADMIN_PATH) ?>/produits" class="px-3 py-2 rounded-sm border border-border hover:bg-background">Retour à la liste</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div>
        <div class="w-full aspect-square rounded-sm border border-border overflow-hidden bg-card flex items-center justify-center">
          <?php if ($main): ?>
            <img src="<?= htmlspecialchars($main) ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="ap-main w-full h-full object-cover fade-in" />
          <?php else: ?>
            <div class="text-foreground/40">Aucune image</div>
          <?php endif; ?>
        </div>
        <?php if (count($images) > 1): ?>
        <div class="mt-3 flex gap-2 flex-wrap" id="thumbs">
          <?php foreach (array_slice($images, 0, 6) as $g): ?>
            <img src="<?= htmlspecialchars($g) ?>" alt="" class="w-16 h-16 rounded-sm border border-border object-cover cursor-pointer thumb" />
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
      <div>
        <div class="text-sm text-foreground/60 uppercase tracking-wider mb-1"><?= htmlspecialchars($p['category_name'] ?? 'Sans catégorie') ?></div>
        <h3 class="font-display text-2xl text-foreground mb-2 flex items-center gap-2">
          <?= htmlspecialchars($p['name']) ?>
          <?php if ((int)$p['is_active'] !== 1): ?>
            <span class="px-2 py-0.5 rounded bg-foreground/10 text-foreground/70 text-xs">Inactif</span>
          <?php endif; ?>
        </h3>
        <div class="text-lg font-semibold text-foreground mb-4"><?= number_format((float)$p['price'], 2, ',', ' ') ?> €</div>
        <?php if (!empty($p['sizes'])): ?>
          <div class="mb-3">
            <label class="block text-sm mb-1">Tailles</label>
            <div class="flex flex-wrap gap-2">
              <?php foreach (array_filter(array_map('trim', explode(',', $p['sizes']))) as $s): ?>
                <span class="px-2 py-1 rounded-sm border border-border text-sm"><?= htmlspecialchars($s) ?></span>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
        <div class="prose prose-sm max-w-none text-foreground/80" style="white-space:pre-line;">
          <?= nl2br(htmlspecialchars($p['description'] ?? '')) ?>
        </div>

        <div class="mt-6 flex items-center gap-2">
          <a href="/detail-produit?id=<?= (int)$p['id'] ?>" target="_blank" class="px-3 py-2 rounded-sm border border-border hover:bg-background flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M21 10v11H3V3h11"/></svg>
            <span>Voir public</span>
          </a>
          <?php $ADMIN_PATH2 = $ADMIN_PATH; ?>
          <a href="<?= htmlspecialchars($ADMIN_PATH2) ?>/produits/modifier?id=<?= (int)$p['id'] ?>" class="px-3 py-2 rounded-sm border border-border hover:bg-background flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
            <span>Modifier</span>
          </a>
          <form method="post" action="<?= htmlspecialchars($ADMIN_PATH2) ?>/produits" onsubmit="return confirm('Supprimer ce produit ?');">
            <input type="hidden" name="action" value="delete" />
            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>" />
            <button class="px-3 py-2 rounded-sm border border-destructive text-destructive hover:bg-destructive/10 flex items-center gap-1">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M14 10a2 2 0 0 0-4 0"/></svg>
              <span>Supprimer</span>
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
// Simple carousel: switch main image on thumb click, arrows if >1 image
(function(){
  var main = document.querySelector('.aspect-square img');
  var prev = document.querySelector('.ap-prev');
  var next = document.querySelector('.ap-next');
  var thumbs = Array.from(document.querySelectorAll('#thumbs .thumb'));
  var idx = 0;
  if (!main) return;
  var images = thumbs.map(function(t){ return t.getAttribute('src'); });
  if (images.length === 0 && main.getAttribute('src')) images = [main.getAttribute('src')];
  function show(i){ if (i<0||i>=images.length) return; idx=i; if(main){ main.classList.remove('fade-in'); main.classList.add('fade-out'); setTimeout(function(){ main.src = images[idx]; main.classList.remove('fade-out'); main.classList.add('fade-in'); }, 120); } }
  thumbs.forEach(function(t,i){ t.addEventListener('click', function(){ show(i); }); });
  document.addEventListener('keydown', function(e){ if(e.key==='ArrowLeft') show(Math.max(0, idx-1)); if(e.key==='ArrowRight') show(Math.min(images.length-1, idx+1)); });
  if(prev) prev.addEventListener('click', function(){ show(Math.max(0, idx-1)); });
  if(next) next.addEventListener('click', function(){ show(Math.min(images.length-1, idx+1)); });
})();
</script>
