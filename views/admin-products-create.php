<?php
require_once __DIR__ . '/../lib/sqlite.php';
$pdo = db();
$cfg = file_exists(__DIR__.'/../config.php') ? include __DIR__.'/../config.php' : [];
$ADMIN_PATH = $cfg['admin_path'] ?? '/tower-mediaforester';

$cats = $pdo->query('SELECT id, name FROM categories ORDER BY sort_order ASC, name ASC')->fetchAll(PDO::FETCH_ASSOC);
$errors = [];
$message = null;
// Load tags
$all_tags = $pdo->query('SELECT id, name, slug, color_bg, color_text, is_system FROM tags ORDER BY is_system DESC, name ASC')->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $slug = slugify($name);
  $price = (float)($_POST['price'] ?? 0);
  $category_id = $_POST['category_id'] !== '' ? (int)$_POST['category_id'] : null;
  $description = trim($_POST['description'] ?? '');
  $image_url = ''; // URL removed; only file upload is used for image
  $stock = (int)($_POST['stock'] ?? 0);
  $is_active = isset($_POST['is_active']) ? 1 : 0;
  $made_to_order = isset($_POST['made_to_order']) ? 1 : 0;
  // Determine has_sizes from selected sizes
  $selected_sizes = array_map('intval', $_POST['sizes'] ?? []);
  $has_sizes = count($selected_sizes) > 0 ? 1 : 0;

  if ($name === '') $errors[] = 'Le nom du produit est requis';
  if ($price < 0) $errors[] = 'Le prix ne peut pas être négatif';

  // Upload fichier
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

  // Enforce tag rules (max 2; include 'sur-commande' if made_to_order=1)
  $selected_tags = array_map('intval', $_POST['tags'] ?? []);
  // fetch sur-commande id
  $surId = (int)($pdo->query("SELECT id FROM tags WHERE slug='sur-commande'")->fetchColumn() ?: 0);
  if ($made_to_order && $surId && !in_array($surId, $selected_tags, true)) {
    $errors[] = 'Ce produit est sur commande: le tag "Sur commande" est obligatoire.';
  }
  if (count($selected_tags) > 2) {
    $errors[] = 'Vous ne pouvez sélectionner que 2 tags maximum par produit.';
  }

  if (!$errors) {
    try {
      $stmt = $pdo->prepare('INSERT INTO products (name, slug, category_id, price, description, sizes, stock, is_active, made_to_order, has_sizes, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, datetime("now"), datetime("now"))');
      $stmt->execute([$name, $slug, $category_id, $price, $description, '', $stock, $is_active, $made_to_order, $has_sizes]);
      $pid = (int)$pdo->lastInsertId();
      // Save size stock if has_sizes
      if ($has_sizes) {
        $selected_ids = array_map('intval', $_POST['sizes'] ?? []);
        $ps = $_POST['size_stock'] ?? [];
        $insps = $pdo->prepare('INSERT OR REPLACE INTO product_size_stock (product_id, size_id, stock) VALUES (?, ?, ?)');
        foreach ($selected_ids as $sid) {
          $stk = max(0, (int)($ps[$sid] ?? 0));
          if ($sid > 0) { $insps->execute([$pid, $sid, $stk]); }
        }
      }
      // Save tags
      $tag_insert = $pdo->prepare('INSERT INTO product_tags (product_id, tag_id) VALUES (?, ?)');
      foreach ($selected_tags as $tid) {
        $tag_insert->execute([$pid, $tid]);
      }
      // Save main image file to gallery as primary (sort_order 0)
      if (!empty($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $uploadsDir = __DIR__ . '/../uploads/products'; if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0777, true);
        $allowed = ['image/jpeg'=>'.jpg','image/png'=>'.png','image/webp'=>'.webp','image/gif'=>'.gif'];
        $tmp = $_FILES['image_file']['tmp_name'];
        $finfo = new finfo(FILEINFO_MIME_TYPE); $mime = $finfo->file($tmp);
        if (isset($allowed[$mime])) {
          $nameOrig = basename($_FILES['image_file']['name']);
          $ext = $allowed[$mime];
          $base = pathinfo($nameOrig, PATHINFO_FILENAME);
          $safe = preg_replace('~[^a-zA-Z0-9_-]+~','-', $base);
          $filename = $safe . '-' . substr(sha1(uniqid('', true)),0,8) . $ext;
          $destPath = $uploadsDir . '/' . $filename;
          if (move_uploaded_file($tmp, $destPath)) {
            $url = '/uploads/products/' . $filename;
            $pdo->prepare('INSERT INTO products_images (product_id, image_url, sort_order, created_at) VALUES (?, ?, ?, datetime("now"))')->execute([$pid, $url, 0]);
          }
        }
      }
      // flash success
      $_SESSION['flash_success'] = 'Produit ajouté avec succès';
      // Save gallery files (multi)
      if (!empty($_FILES['gallery_files']) && !empty($_FILES['gallery_files']['name'][0])) {
        $uploadsDir = __DIR__ . '/../uploads/products';
        if (!is_dir($uploadsDir)) { mkdir($uploadsDir, 0777, true); }
        $allowed = ['image/jpeg'=>'.jpg','image/png'=>'.png','image/webp'=>'.webp','image/gif'=>'.gif'];
        $ins = $pdo->prepare('INSERT INTO products_images (product_id, image_url, sort_order, created_at) VALUES (?, ?, ?, datetime("now"))');
        $count = count($_FILES['gallery_files']['name']);
        for ($i=0; $i<$count; $i++) {
          if ($_FILES['gallery_files']['error'][$i] !== UPLOAD_ERR_OK) continue;
          $tmp = $_FILES['gallery_files']['tmp_name'][$i];
          $nameOrig = basename($_FILES['gallery_files']['name'][$i]);
          $finfo = new finfo(FILEINFO_MIME_TYPE);
          $mime = $finfo->file($tmp);
          if (!isset($allowed[$mime])) continue;
          $base = pathinfo($nameOrig, PATHINFO_FILENAME);
          $ext = $allowed[$mime];
          $safe = preg_replace('~[^a-zA-Z0-9_-]+~','-', $base);
          $filename = $safe . '-' . substr(sha1(uniqid('', true)),0,8) . $ext;
          $destPath = $uploadsDir . '/' . $filename;
          if (move_uploaded_file($tmp, $destPath)) {
            $url = '/uploads/products/' . $filename;
            $ins->execute([$pid, $url, $i]);
          }
        }
      }
      header('Location: ' . $ADMIN_PATH . '/produits');
      exit;
    } catch (PDOException $e) {
      if (str_contains($e->getMessage(), 'UNIQUE')) $errors[] = 'Un produit avec le même slug existe déjà';
      else $errors[] = 'Erreur: ' . htmlspecialchars($e->getMessage());
    }
  }
}
?>

<section class="pt-24 pb-10">
  <div class="container mx-auto px-4">
    <div class="flex items-center justify-between mb-5">
      <div>
        <h2 class="font-display text-2xl text-foreground">Ajouter un produit</h2>
        <div class="text-sm text-foreground/60 mt-1">Remplissez les informations ci-dessous puis enregistrez.</div>
      </div>
      <a href="<?= htmlspecialchars($ADMIN_PATH) ?>/produits" class="px-3 py-2 rounded-sm border border-border hover:bg-background">Retour à la liste</a>
    </div>

    <?php if (!empty($errors)): ?>
      <div class="mb-4 p-3 rounded-sm border border-destructive text-destructive-foreground bg-destructive/10">
        <ul style="margin:0;padding-left:18px;">
          <?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="bg-background/60 border border-border rounded-sm p-4">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm mb-1">Nom</label>
          <input name="name" class="w-full border border-border rounded-sm bg-background p-2" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required />
        </div>
        <div>
          <label class="block text-sm mb-1">Catégorie</label>
          <select name="category_id" class="w-full border border-border rounded-sm bg-background p-2">
            <option value="">—</option>
            <?php foreach ($cats as $c): $sel = (isset($_POST['category_id']) && (int)$_POST['category_id']===(int)$c['id']) ? 'selected' : ''; ?>
              <option value="<?= (int)$c['id'] ?>" <?= $sel ?>><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-sm mb-1">Prix (€)</label>
          <input name="price" type="number" step="0.01" min="0" class="w-full border border-border rounded-sm bg-background p-2" value="<?= htmlspecialchars($_POST['price'] ?? '0') ?>" />
        </div>
        <div>
          <label class="block text-sm mb-1">Stock</label>
          <input name="stock" type="number" step="1" min="0" class="w-full border border-border rounded-sm bg-background p-2" value="<?= htmlspecialchars($_POST['stock'] ?? '0') ?>" />
        </div>
        <div>
          <label class="block text-sm mb-1">Image principale (fichier)</label>
          <div class="border-2 border-dashed border-border rounded-sm bg-background/50 p-3 flex flex-col items-center justify-center text-foreground/60 hover:bg-background/70 transition-colors relative">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mb-1"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
            <div class="text-xs">Glisser-déposer ou cliquer pour choisir</div>
            <input id="main_file" name="image_file" type="file" accept="image/*" class="opacity-0 absolute inset-0 w-full h-full cursor-pointer" />
          </div>
          <div id="main_preview" class="mt-2 hidden relative w-[150px] h-[150px] rounded-sm border border-border overflow-hidden bg-card">
            <img id="main_preview_img" src="" alt="Aperçu" class="w-full h-full object-contain" />
            <button type="button" id="main_preview_clear" class="absolute top-1 right-1 w-6 h-6 rounded-full bg-destructive text-destructive-foreground flex items-center justify-center shadow-md hover:bg-destructive/90 transition-colors" title="Retirer l'image">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
          </div>
        </div>
        <div class="md:col-span-2">
          <label class="block text-sm mb-1">Galerie (plusieurs images)</label>
          <div class="border-2 border-dashed border-border rounded-sm bg-background/50 p-3 flex flex-col items-center justify-center text-foreground/60 hover:bg-background/70 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mb-1"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
            <div class="text-xs">Glisser-déposer des images ici ou cliquer pour sélectionner</div>
            <input id="gallery_files" name="gallery_files[]" type="file" accept="image/*" multiple class="opacity-0 absolute w-full h-full cursor-pointer" style="inset:auto; margin-top:-28px; height:48px;" />
          </div>
          <div class="text-xs text-foreground/60 mt-1">Formats: jpg, png, webp, gif — vous pouvez en sélectionner plusieurs</div>
          <div id="gallery_preview" class="mt-2 flex flex-wrap gap-3"></div>
        </div>
        <div class="md:col-span-2">
          <label class="block text-sm mb-1">Description</label>
          <textarea name="description" class="w-full border border-border rounded-sm bg-background p-2" rows="5" placeholder="Détails produit"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>
        <?php $sizes_list = $pdo->query('SELECT id, name FROM sizes WHERE active=1 ORDER BY sort_order ASC, name ASC')->fetchAll(PDO::FETCH_ASSOC); ?>
        <div class="md:col-span-2">
          <label class="block text-sm mb-1">Tailles disponibles (sélection max selon votre catalogue)</label>
          <div class="flex flex-wrap gap-3 mb-3">
            <?php foreach ($sizes_list as $sz): $checked = in_array((int)$sz['id'], array_map('intval', $_POST['sizes'] ?? []), true); ?>
              <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="sizes[]" value="<?= (int)$sz['id'] ?>" <?= $checked ? 'checked' : '' ?> />
                <span class="px-2 py-1 border rounded-sm"><?= htmlspecialchars($sz['name']) ?></span>
              </label>
            <?php endforeach; ?>
          </div>

          <?php $selected_ids = array_map('intval', $_POST['sizes'] ?? []); ?>
          <?php if (!empty($selected_ids)): ?>
            <label class="block text-sm mb-1">Stock par taille</label>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
              <?php foreach ($sizes_list as $sz): if (!in_array((int)$sz['id'], $selected_ids, true)) continue; $val = $_POST['size_stock'][$sz['id']] ?? ''; ?>
                <div>
                  <label class="block text-sm mb-1">Stock <?= htmlspecialchars($sz['name']) ?></label>
                  <input name="size_stock[<?= (int)$sz['id'] ?>]" type="number" min="0" class="w-full border border-border rounded-sm bg-background p-2" value="<?= htmlspecialchars($val) ?>" />
                </div>
              <?php endforeach; ?>
            </div>
            <div class="text-xs text-foreground/60 mt-1">Le stock global sera ignoré si des tailles sont définies.</div>
          <?php else: ?>
            <div class="text-xs text-foreground/60">Aucune taille sélectionnée: seul le stock global s'applique.</div>
          <?php endif; ?>
        </div>
        <div>
          <label class="block text-sm mb-1">Tags (max 2)</label>
          <div class="flex flex-wrap gap-3">
            <?php foreach ($all_tags as $t): ?>
              <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="tags[]" value="<?= (int)$t['id'] ?>" <?= in_array((int)$t['id'], array_map('intval', $_POST['tags'] ?? []), true) ? 'checked' : '' ?> />
                <span style="display:inline-block;padding:2px 6px;border-radius:4px;background:<?= htmlspecialchars($t['color_bg']) ?>;color:<?= htmlspecialchars($t['color_text']) ?>;">
                  <?= htmlspecialchars($t['name']) ?>
                </span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="md:col-span-2 flex flex-col gap-2">
          <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="is_active" <?= !isset($_POST['is_active']) || $_POST['is_active'] ? 'checked' : '' ?> />
            <span>Actif</span>
          </label>
          <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="made_to_order" <?= isset($_POST['made_to_order']) && $_POST['made_to_order'] ? 'checked' : '' ?> />
            <span>Produit sur commande (ne peut pas être ajouté au panier)</span>
          </label>
        </div>
      </div>
      <div class="mt-4 flex justify-end gap-2">
        <a href="<?= htmlspecialchars($ADMIN_PATH) ?>/produits" class="px-3 py-2 border border-border rounded-sm">Annuler</a>
        <button type="submit" class="px-3 py-2 rounded-sm bg-foreground text-background font-semibold">Enregistrer</button>
      </div>
    </form>
  </div>
</section>

<script>
// Drag & drop amélioration visuelle (main upload uses URL; gallery uses file input)
(function(){
  var fileInput = document.querySelector('input[name="image_file"]');
  // No longer using single file input here; keep visual drag for any file input if needed
  if (!fileInput) return;
  var wrap = fileInput.closest('div');
  ['dragover','dragleave','drop'].forEach(function(evt){
    wrap.addEventListener(evt, function(e){
      e.preventDefault();
      if (evt==='dragover') wrap.style.background = 'rgba(0,0,0,0.03)';
      else wrap.style.background = '';
    });
  });
  wrap.addEventListener('drop', function(e){
    if (e.dataTransfer.files && e.dataTransfer.files.length) {
      fileInput.files = e.dataTransfer.files;
    }
  });
})();
</script>
<script>
// Image preview for create product (file + gallery)
(function(){
  var mainFile = document.getElementById('main_file');
  var mainWrap = document.getElementById('main_preview');
  var mainImg = document.getElementById('main_preview_img');
  var mainClear = document.getElementById('main_preview_clear');
  var galleryInput = document.getElementById('gallery_files');
  var galleryPreview = document.getElementById('gallery_preview');

  function mainShow(src){ if(!src){ mainHide(); return; } mainImg.src = src; mainWrap.classList.remove('hidden'); }
  function mainHide(){ mainImg.src=''; mainWrap.classList.add('hidden'); }

  if (mainFile) {
    mainFile.addEventListener('change', function(){
      var f = this.files && this.files[0];
      if(!f){ mainHide(); return; }
      var rdr = new FileReader();
      rdr.onload = function(e){ mainShow(e.target.result); };
      rdr.readAsDataURL(f);
    });
  }
  if (mainClear) {
    mainClear.addEventListener('click', function(){
      if (mainFile) mainFile.value='';
      mainHide();
    });
  }

  function createThumb(src, idx){
    var item = document.createElement('div');
    item.className = 'relative w-[150px] h-[150px] rounded-sm border border-border overflow-hidden bg-card';
    var img = document.createElement('img');
    img.src = src; img.className = 'w-full h-full object-contain';
    var btn = document.createElement('button');
    btn.type='button'; btn.className='absolute top-1 right-1 w-6 h-6 rounded-full bg-destructive text-destructive-foreground flex items-center justify-center shadow-md hover:bg-destructive/90 transition-colors';
    btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';
    btn.addEventListener('click', function(e){
      e.preventDefault();
      var files = Array.from(galleryInput.files);
      files.splice(idx,1);
      var dt = new DataTransfer();
      files.forEach(f=>dt.items.add(f));
      galleryInput.files = dt.files;
      item.remove();
    });
    item.appendChild(img); item.appendChild(btn); return item;
  }

  if (galleryInput) {
    galleryInput.addEventListener('change', function(){
      galleryPreview.innerHTML='';
      Array.from(this.files).forEach(function(file, i){
        var rdr = new FileReader();
        rdr.onload = function(e){ galleryPreview.appendChild(createThumb(e.target.result, i)); };
        rdr.readAsDataURL(file);
      });
    });
  }
})();
</script>
