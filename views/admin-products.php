<?php
require_once __DIR__ . '/../lib/sqlite.php';
$pdo = db();

// Fetch categories for select
$cats = $pdo->query('SELECT id, name FROM categories ORDER BY sort_order ASC, name ASC')->fetchAll(PDO::FETCH_ASSOC);

$errors = [];
$message = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';
  if ($action === 'toggle') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
      $pdo->exec('UPDATE products SET is_active = CASE WHEN is_active=1 THEN 0 ELSE 1 END, updated_at = datetime("now") WHERE id = '.(int)$id);
      $message = 'Statut mis à jour';
    }
  } elseif ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
      $pdo->prepare('DELETE FROM products_images WHERE product_id = ?')->execute([$id]);
      $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
      $message = 'Produit supprimé';
      $_SESSION['flash_success'] = $message;
      header('Location: ' . (($GLOBALS['ADMIN_PATH'] ?? (include __DIR__.'/../config.php')['admin_path'] ?? '/tower-mediaforester')) . '/produits');
      exit;
    }
  } elseif ($action === 'update') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $slug = slugify($name);
    $price = (float)($_POST['price'] ?? 0);
    $category_id = $_POST['category_id'] !== '' ? (int)$_POST['category_id'] : null;
    $description = trim($_POST['description'] ?? '');
    $image_url = trim($_POST['image_url'] ?? '');
    $stock = (int)($_POST['stock'] ?? 0);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $sku = trim($_POST['sku'] ?? '');
    $weight = $_POST['weight'] !== '' ? (float)$_POST['weight'] : null;

    if ($name === '') $errors[] = 'Le nom du produit est requis';
    if ($price < 0) $errors[] = 'Le prix ne peut pas être négatif';

    if (!$errors && $id) {
      try {
        $stmt = $pdo->prepare('UPDATE products SET name=?, slug=?, category_id=?, price=?, description=?, image_url=?, stock=?, is_active=?, sku=?, weight=?, updated_at=datetime("now") WHERE id=?');
        $stmt->execute([$name,$slug,$category_id,$price,$description,$image_url,$stock,$is_active,$sku,$weight,$id]);
        $message = 'Produit mis à jour';
      } catch (PDOException $e) {
        if (str_contains($e->getMessage(), 'UNIQUE')) $errors[] = 'Slug déjà utilisé';
        else $errors[] = 'Erreur: ' . htmlspecialchars($e->getMessage());
      }
    }
  } elseif ($action === 'create') {
    $name = trim($_POST['name'] ?? '');
    $slug = slugify($name);
    $price = (float)($_POST['price'] ?? 0);
    $category_id = $_POST['category_id'] !== '' ? (int)$_POST['category_id'] : null;
    $description = trim($_POST['description'] ?? '');
    $image_url = trim($_POST['image_url'] ?? '');
    $stock = (int)($_POST['stock'] ?? 0);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $sku = trim($_POST['sku'] ?? '');
    $weight = $_POST['weight'] !== '' ? (float)$_POST['weight'] : null;

    // Handle image upload if provided
    if (!empty($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
      $tmp = $_FILES['image_file']['tmp_name'];
      $nameOrig = basename($_FILES['image_file']['name']);
      $finfo = new finfo(FILEINFO_MIME_TYPE);
      $mime = $finfo->file($tmp);
      $allowed = ['image/jpeg'=>'.jpg','image/png'=>'.png','image/webp'=>'.webp','image/gif'=>'.gif'];
      if (!isset($allowed[$mime])) {
        $errors[] = 'Format d\'image non supporté (jpeg, png, webp, gif)';
      } else {
        $uploadsDir = __DIR__ . '/../uploads/products';
        if (!is_dir($uploadsDir)) { mkdir($uploadsDir, 0777, true); }
        $base = pathinfo($nameOrig, PATHINFO_FILENAME);
        $ext = $allowed[$mime];
        $safe = preg_replace('~[^a-zA-Z0-9_-]+~','-', $base);
        $filename = $safe . '-' . substr(sha1(uniqid('', true)),0,8) . $ext;
        $destPath = $uploadsDir . '/' . $filename;
        if (!move_uploaded_file($tmp, $destPath)) {
          $errors[] = "Échec de l'upload de l'image";
        } else {
          $image_url = '/uploads/products/' . $filename;
        }
      }
    }

    if ($name === '') $errors[] = 'Le nom du produit est requis';
    if ($price < 0) $errors[] = 'Le prix ne peut pas être négatif';

    if (!$errors) {
      try {
        $stmt = $pdo->prepare('INSERT INTO products (name, slug, category_id, price, description, image_url, stock, is_active, sku, weight, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, datetime("now"), datetime("now"))');
        $stmt->execute([$name, $slug, $category_id, $price, $description, $image_url, $stock, $is_active, $sku, $weight]);
        $message = 'Produit ajouté avec succès';
      } catch (PDOException $e) {
        if (str_contains($e->getMessage(), 'UNIQUE')) $errors[] = 'Un produit avec le même slug existe déjà';
        else $errors[] = 'Erreur: ' . htmlspecialchars($e->getMessage());
      }
    }
  }
}

// Filters
$filterCat = isset($_GET['category_id']) && $_GET['category_id'] !== '' ? (int)$_GET['category_id'] : null;
$filterStatus = isset($_GET['status']) && $_GET['status'] !== '' ? (int)$_GET['status'] : null;

$sql = 'SELECT p.id, p.name, p.slug, p.price, p.stock, p.is_active, p.created_at, p.description, p.sizes, c.name AS category_name';
$sql .= ' FROM products p LEFT JOIN categories c ON c.id = p.category_id';
$where = [];
$params = [];
if ($filterCat !== null) { $where[] = 'p.category_id = ?'; $params[] = $filterCat; }
if ($filterStatus !== null) { $where[] = 'p.is_active = ?'; $params[] = $filterStatus; }
if ($where) { $sql .= ' WHERE ' . implode(' AND ', $where); }
$sql .= ' ORDER BY p.id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
// Load tags for each product
$tagsStmt = $pdo->prepare('SELECT t.id, t.name, t.color_bg, t.color_text FROM product_tags pt JOIN tags t ON t.id = pt.tag_id WHERE pt.product_id = ? ORDER BY t.is_system DESC, t.name ASC');
foreach ($rows as &$row) {
  $tagsStmt->execute([(int)$row['id']]);
  $row['tags'] = $tagsStmt->fetchAll(PDO::FETCH_ASSOC);
}
unset($row);
// prepare once for thumbs
$pdoThumbStmt = $pdo->prepare('SELECT image_url FROM products_images WHERE product_id = ? ORDER BY sort_order ASC, id ASC LIMIT 3');
?>

<section class="pt-24 pb-10">
  <div class="container mx-auto px-4">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between mb-5">
      <div>
        <h2 class="font-display text-2xl text-foreground flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        <span>Produits</span>
      </h2>
        <div class="text-sm text-foreground/60 mt-1">Gérez vos produits. Ajoutez, filtrez, mettez en avant.</div>
      </div>
      <form method="get" class="flex flex-wrap items-end gap-3">
        <div>
          <label class="block text-xs mb-1 text-foreground/70">Catégorie</label>
          <div class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-foreground/50">
              <path d="M3 4h18"/><path d="M7 8h10"/><path d="M10 12h4"/>
            </svg>
            <select name="category_id" class="border border-border rounded-sm bg-background p-2">
              <option value="">Toutes</option>
              <?php foreach ($cats as $c): $sel = ($filterCat === (int)$c['id']) ? 'selected' : ''; ?>
                <option value="<?= (int)$c['id'] ?>" <?= $sel ?>><?= htmlspecialchars($c['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div>
          <label class="block text-xs mb-1 text-foreground/70">Statut</label>
          <div class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-foreground/50">
              <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
            </svg>
            <select name="status" class="border border-border rounded-sm bg-background p-2">
              <option value="">Tous</option>
              <option value="1" <?= $filterStatus === 1 ? 'selected' : '' ?>>Actif</option>
              <option value="0" <?= $filterStatus === 0 ? 'selected' : '' ?>>Inactif</option>
            </select>
          </div>
        </div>
        <div class="flex items-center gap-2 mt-4 sm:mt-0">
          <button class="px-3 py-2 rounded-sm bg-foreground text-background text-sm font-semibold hover:opacity-90 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h18"/><path d="M8 8h8"/><path d="M10 12h4"/></svg>
            <span>Filtrer</span>
          </button>
          <a href="<?= htmlspecialchars(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)) ?>" class="px-3 py-2 border border-border rounded-sm text-sm hover:bg-background flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a10 10 0 0 1 14.7-5.37L23 10"/><path d="M1 14l4.29 5.37A10 10 0 0 0 20.49 15"/></svg>
            <span>Réinitialiser</span>
          </a>
        </div>
      </form>
      <div class="flex gap-2">
        <a href="<?= htmlspecialchars(($GLOBALS['ADMIN_PATH'] ?? (include __DIR__.'/../config.php')['admin_path'] ?? '/tower-mediaforester')) ?>/produits-phares" class="px-3 py-2 rounded-sm border border-border hover:bg-background flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15 8.5 22 9.3 17 14 18.5 21 12 17.8 5.5 21 7 14 2 9.3 9 8.5 12 2"/></svg>
          <span>Mettre en avant</span>
        </a>
        <a href="<?= htmlspecialchars(($GLOBALS['ADMIN_PATH'] ?? (include __DIR__.'/../config.php')['admin_path'] ?? '/tower-mediaforester')) ?>/produits/ajouter" class="px-3 py-2 rounded-sm bg-foreground text-background text-sm font-semibold hover:opacity-90 flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          <span>Ajouter</span>
        </a>
      </div>
    </div>

    <?php if (!empty($message)): ?>
      <div id="toast" class="fixed top-16 right-4 z-[60] px-4 py-2 rounded-sm bg-foreground text-background shadow-soft"><?= htmlspecialchars($message) ?></div>
      <script>setTimeout(function(){ var t=document.getElementById('toast'); if(t){ t.style.opacity='0'; t.style.transition='opacity 400ms'; setTimeout(function(){ t.remove(); }, 450); }}, 1800);</script>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_success'])): ?>
      <div id="toast2" class="fixed top-16 right-4 z-[60] px-4 py-2 rounded-sm bg-foreground text-background shadow-soft"><?= htmlspecialchars($_SESSION['flash_success']) ?></div>
      <script>setTimeout(function(){ var t=document.getElementById('toast2'); if(t){ t.style.opacity='0'; t.style.transition='opacity 400ms'; setTimeout(function(){ t.remove(); }, 450); }}, 1800);</script>
      <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
      <div class="mb-4 p-3 rounded-sm border border-destructive text-destructive-foreground bg-destructive/10">
        <ul style="margin:0;padding-left:18px;">
          <?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="space-y-3">
      <?php if (!$rows): ?>
        <div class="p-4 text-foreground/60 border border-border rounded-sm bg-background/60">Aucun produit.</div>
      <?php else: foreach ($rows as $r): ?>
        <div class="border border-border rounded-sm bg-background/60 hover:bg-background/80 transition-colors product-card cursor-pointer" data-href="<?= htmlspecialchars(($GLOBALS['ADMIN_PATH'] ?? (include __DIR__.'/../config.php')['admin_path'] ?? '/tower-mediaforester')) ?>/produits/apercu?id=<?= (int)$r['id'] ?>" data-public="/detail-produit?id=<?= (int)$r['id'] ?>">
          <div class="p-3 sm:p-4 flex gap-3 sm:gap-4 items-start">
            <div class="w-[96px] h-[96px] bg-card border border-border rounded-sm overflow-hidden flex-shrink-0">
              <?php 
                $q = $pdo->prepare('SELECT image_url FROM products_images WHERE product_id = ? ORDER BY sort_order ASC, id ASC LIMIT 1');
                $q->execute([(int)$r['id']]);
                $thumbUrl = $q->fetchColumn() ?: '';
              ?>
              <?php if (!empty($thumbUrl)): ?>
                <img src="<?= htmlspecialchars($thumbUrl) ?>" alt="" style="width:100%;height:100%;object-fit:cover;" />
              <?php else: ?>
                <div class="w-full h-full flex items-center justify-center text-foreground/30 text-xs">Aperçu</div>
              <?php endif; ?>
            </div>
            <div class="flex-1 min-w-0">
              <div class="flex flex-wrap items-center gap-2 mb-1">
                <div class="font-medium text-foreground truncate"><?= htmlspecialchars($r['name']) ?></div>
                <div class="text-xs text-foreground/60">• <?= htmlspecialchars($r['category_name'] ?? 'Sans catégorie') ?><?php if(!empty($r['sizes'])): ?> • Tailles: <?= htmlspecialchars($r['sizes']) ?><?php endif; ?></div>
                <?php if ((int)$r['is_active'] === 1): ?>
                  <span class="px-2 py-0.5 rounded bg-green-600/15 text-green-700 text-xs">Actif</span>
                <?php else: ?>
                  <span class="px-2 py-0.5 rounded bg-foreground/10 text-foreground/70 text-xs">Inactif</span>
                <?php endif; ?>
              </div>
              <div class="text-sm text-foreground/70 line-clamp-2" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;"><?= htmlspecialchars($r['description'] ?? '') ?></div>
              <div class="mt-2 flex flex-wrap items-center gap-3 text-sm text-foreground/70">
                <div><span class="text-foreground/60">Prix:</span> <strong><?= number_format((float)$r['price'], 2, ',', ' ') ?> €</strong></div>
                <div><span class="text-foreground/60">Stock:</span> <?= (int)$r['stock'] ?></div>
                <div class="text-foreground/60">Créé: <?= htmlspecialchars($r['created_at']) ?></div>
              </div>
              <?php if (!empty($r['tags'])): ?>
                <div class="mt-2 flex flex-wrap gap-1">
                  <?php foreach (array_slice($r['tags'], 0, 2) as $tag): ?>
                    <span class="inline-block text-xs font-medium px-2 py-1 rounded-sm" style="background:<?= htmlspecialchars($tag['color_bg']) ?>;color:<?= htmlspecialchars($tag['color_text']) ?>;">
                      <?= htmlspecialchars($tag['name']) ?>
                    </span>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
              <div class="mt-3 flex flex-wrap gap-2">
                <form method="post" class="inline" onClick="event.stopPropagation()">
                  <input type="hidden" name="action" value="toggle" />
                  <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
                  <button class="px-2 py-1 rounded-sm border border-border hover:bg-background text-sm"><?= (int)$r['is_active'] ? 'Désactiver' : 'Activer' ?></button>
                </form>
                <?php $ADMIN_PATH2 = ($GLOBALS['ADMIN_PATH'] ?? (include __DIR__.'/../config.php')['admin_path'] ?? '/tower-mediaforester'); ?>
                <a href="<?= htmlspecialchars($ADMIN_PATH2) ?>/produits/modifier?id=<?= (int)$r['id'] ?>" class="px-2 py-1 rounded-sm border border-border hover:bg-background text-sm flex items-center gap-1" onClick="event.stopPropagation()">
                  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-foreground/70"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                  <span>Modifier</span>
                </a>
                <form method="post" class="inline" onsubmit="event.stopPropagation(); return confirm('Supprimer ce produit ?');">
                  <input type="hidden" name="action" value="delete" />
                  <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
                  <button class="px-2 py-1 rounded-sm border border-destructive text-destructive hover:bg-destructive/10 text-sm">Supprimer</button>
                </form>
              </div>
              <div class="mt-2 flex items-center gap-1">
                <?php
                  $pdoThumbStmt->execute([(int)$r['id']]);
                  $ts = $pdoThumbStmt->fetchAll(PDO::FETCH_COLUMN);
                  foreach ($ts as $t): ?>
                    <img src="<?= htmlspecialchars($t) ?>" alt="" style="width:28px;height:28px;object-fit:cover;border-radius:3px;border:1px solid rgba(0,0,0,0.06)" />
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>
<script>
// Make product cards clickable to open preview; Shift+click opens public detail
(function(){
  document.querySelectorAll('.product-card').forEach(function(card){
    card.addEventListener('click', function(e){
      var t = e.target;
      while (t && t !== card) {
        if (['A','BUTTON','INPUT','SELECT','TEXTAREA','LABEL'].includes(t.tagName)) return;
        t = t.parentElement;
      }
      var url = card.getAttribute('data-href');
      if (url) window.location.href = url;
    });
  });
})();
</script>

<!-- Form modal removed: moved to dedicated page /produits/ajouter -->
  
</div>

<script>
</script>
