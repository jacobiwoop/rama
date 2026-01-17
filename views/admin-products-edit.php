<?php
require_once __DIR__ . '/../lib/sqlite.php';
$pdo = db();
$cfg = file_exists(__DIR__.'/../config.php') ? include __DIR__.'/../config.php' : [];
$ADMIN_PATH = $cfg['admin_path'] ?? '/tower-mediaforester';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { http_response_code(400); echo '<section class="pt-24 pb-10"><div class="container mx-auto px-4">ID produit manquant.</div></section>'; return; }

$cats = $pdo->query('SELECT id, name FROM categories ORDER BY sort_order ASC, name ASC')->fetchAll(PDO::FETCH_ASSOC);
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$p) { http_response_code(404); echo '<section class="pt-24 pb-10"><div class="container mx-auto px-4">Produit introuvable.</div></section>'; return; }

// Load existing gallery images
$gal = $pdo->prepare('SELECT id, image_url, sort_order FROM products_images WHERE product_id = ? ORDER BY sort_order ASC, id ASC');
$gal->execute([$id]);
$gallery_rows = $gal->fetchAll(PDO::FETCH_ASSOC);

$errors = [];
// Load tags and existing product tags
$all_tags = $pdo->query('SELECT id, name, slug, color_bg, color_text, is_system FROM tags ORDER BY is_system DESC, name ASC')->fetchAll(PDO::FETCH_ASSOC);
$pt = $pdo->prepare('SELECT tag_id FROM product_tags WHERE product_id = ?');
$pt->execute([$id]);
$existing_tag_ids = array_map('intval', $pt->fetchAll(PDO::FETCH_COLUMN));

// Handle gallery actions inline (uploads, delete, reorder)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gallery_action'])) {
  // Upload new gallery files
  if (!empty($_FILES['gallery_files']) && !empty($_FILES['gallery_files']['name'][0])){
    $uploadsDir = __DIR__ . '/../uploads/products'; if (!is_dir($uploadsDir)) mkdir($uploadsDir,0777,true);
    $allowed = ['image/jpeg'=>'.jpg','image/png'=>'.png','image/webp'=>'.webp','image/gif'=>'.gif'];
    $ins = $pdo->prepare('INSERT INTO products_images (product_id, image_url, sort_order, created_at) VALUES (?, ?, ?, datetime("now"))');
    $count = count($_FILES['gallery_files']['name']);
    for ($i=0; $i<$count; $i++) {
      if ($_FILES['gallery_files']['error'][$i] !== UPLOAD_ERR_OK) continue;
      $tmp = $_FILES['gallery_files']['tmp_name'][$i];
      $nameOrig = basename($_FILES['gallery_files']['name'][$i]);
      $finfo = new finfo(FILEINFO_MIME_TYPE); $mime = $finfo->file($tmp);
      if (!isset($allowed[$mime])) continue;
      $base = pathinfo($nameOrig, PATHINFO_FILENAME); $ext = $allowed[$mime];
      $safe = preg_replace('~[^a-zA-Z0-9_-]+~','-', $base);
      $filename = $safe . '-' . substr(sha1(uniqid('', true)),0,8) . $ext;
      $destPath = $uploadsDir . '/' . $filename;
      if (move_uploaded_file($tmp, $destPath)) {
        $url = '/uploads/products/' . $filename;
        $ins->execute([$id, $url, 999]);
      }
    }
  }
  // Update order
  if (!empty($_POST['order']) && is_array($_POST['order'])){
    foreach ($_POST['order'] as $imgId => $ord){
      $pdo->prepare('UPDATE products_images SET sort_order = ?, created_at = created_at WHERE id = ? AND product_id = ?')->execute([(int)$ord,(int)$imgId,$id]);
    }
  }
  // Delete selected
  if (!empty($_POST['delete']) && is_array($_POST['delete'])){
    foreach ($_POST['delete'] as $imgId => $on){
      $pdo->prepare('DELETE FROM products_images WHERE id = ? AND product_id = ?')->execute([(int)$imgId,$id]);
    }
  }
  $_SESSION['flash_success'] = 'Galerie mise à jour';
  header('Location: ' . $ADMIN_PATH . '/produits/modifier?id=' . (int)$id);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $price = (float)($_POST['price'] ?? 0);
  $category_id = $_POST['category_id'] !== '' ? (int)$_POST['category_id'] : null;
  $description = trim($_POST['description'] ?? '');
  $stock = (int)($_POST['stock'] ?? 0);
  $is_active = isset($_POST['is_active']) ? 1 : 0;
  $made_to_order = isset($_POST['made_to_order']) ? 1 : 0;
  // Determine has_sizes from selected sizes
  $selected_sizes = array_map('intval', $_POST['sizes'] ?? []);
  $has_sizes = count($selected_sizes) > 0 ? 1 : 0;
  $image_url = $p['image_url'] ?? '';
  
  if ($name === '') $errors[] = 'Le nom du produit est requis';
  if ($price < 0) $errors[] = 'Le prix ne peut pas être négatif';
  
  // Delete gallery images
  if (!empty($_POST['delete_gallery'])) {
    foreach ($_POST['delete_gallery'] as $imgId => $val) {
      if ($val == '1') {
        $pdo->prepare('DELETE FROM products_images WHERE id = ? AND product_id = ?')->execute([(int)$imgId, $id]);
      }
    }
  }
  
  // Add new gallery files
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
        $ins->execute([$id, $url, 999]);
      }
    }
  }
  
  // Reload gallery rows after changes
  $gal = $pdo->prepare('SELECT id, image_url, sort_order FROM products_images WHERE product_id = ? ORDER BY sort_order ASC, id ASC');
  $gal->execute([$id]);
  $gallery_rows = $gal->fetchAll(PDO::FETCH_ASSOC);
  
  $slug = slugify($name);
  $remove_image = isset($_POST['remove_image']) && $_POST['remove_image'] == '1';
  if ($remove_image) { $image_url = ''; }

  // Upload fichier (optionnel)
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
  $selected_tags = array_map('intval', $_POST['tags'] ?? $existing_tag_ids);
  $surId = (int)($pdo->query("SELECT id FROM tags WHERE slug='sur-commande'")->fetchColumn() ?: 0);
  if ($made_to_order && $surId && !in_array($surId, $selected_tags, true)) {
    $errors[] = 'Ce produit est sur commande: le tag "Sur commande" est obligatoire.';
  }
  if (count($selected_tags) > 2) {
    $errors[] = 'Vous ne pouvez sélectionner que 2 tags maximum par produit.';
  }

  if (!$errors) {
    try {
      $stmt = $pdo->prepare('UPDATE products SET name=?, slug=?, category_id=?, price=?, description=?, sizes=?, stock=?, is_active=?, made_to_order=?, has_sizes=?, updated_at=datetime("now") WHERE id=?');
      $stmt->execute([$name,$slug,$category_id,$price,$description,'',$stock,$is_active,$made_to_order,$has_sizes,$id]);
      // If main image file provided, save as gallery primary (sort 0)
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
            // shift existing orders by +1 and insert new at 0
            $pdo->prepare('UPDATE products_images SET sort_order = sort_order + 1 WHERE product_id = ?')->execute([$id]);
            $pdo->prepare('INSERT INTO products_images (product_id, image_url, sort_order, created_at) VALUES (?, ?, 0, datetime("now"))')->execute([$id,$url]);
          }
        }
      }
      // Save size stock if has_sizes
      $pdo->prepare('DELETE FROM product_size_stock WHERE product_id = ?')->execute([$id]);
      if ($has_sizes) {
        $ps = $_POST['size_stock'] ?? [];
        $insps = $pdo->prepare('INSERT OR REPLACE INTO product_size_stock (product_id, size_id, stock) VALUES (?, ?, ?)');
        foreach ($selected_sizes as $sid) {
          $stk = max(0, (int)($ps[$sid] ?? 0));
          if ($sid > 0) { $insps->execute([$id, $sid, $stk]); }
        }
      }
      // Save tags relations
      $pdo->prepare('DELETE FROM product_tags WHERE product_id = ?')->execute([$id]);
      if (!empty($selected_tags)) {
        $inspt = $pdo->prepare('INSERT OR IGNORE INTO product_tags (product_id, tag_id) VALUES (?, ?)');
        foreach ($selected_tags as $tid) { $inspt->execute([$id, (int)$tid]); }
      }
      $_SESSION['flash_success'] = 'Produit mis à jour';
      header('Location: ' . $ADMIN_PATH . '/produits');
      exit;
    } catch (PDOException $e) {
      if (str_contains($e->getMessage(), 'UNIQUE')) $errors[] = 'Slug déjà utilisé';
      else $errors[] = 'Erreur: ' . htmlspecialchars($e->getMessage());
    }
  }
}
?>

<section class="pt-24 pb-10">
  <div class="container mx-auto px-4">
    <div class="flex items-center justify-between mb-5">
      <h2 class="sr-only">Modifier un produit</h2>
      <div>
        <h2 class="font-display text-2xl text-foreground flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
          <span>Modifier un produit</span>
        </h2>
        <div class="text-sm text-foreground/60 mt-1">Mettez à jour les informations du produit.</div>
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
          <input name="name" class="w-full border border-border rounded-sm bg-background p-2" value="<?= htmlspecialchars($_POST['name'] ?? $p['name']) ?>" required />
        </div>
        <div>
          <label class="block text-sm mb-1">Catégorie</label>
          <select name="category_id" class="w-full border border-border rounded-sm bg-background p-2">
            <option value="">—</option>
            <?php foreach ($cats as $c): $sel = ((int)($p['category_id']) === (int)$c['id']) ? 'selected' : ''; ?>
              <option value="<?= (int)$c['id'] ?>" <?= $sel ?>><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-sm mb-1">Prix (€)</label>
          <input name="price" type="number" step="0.01" min="0" class="w-full border border-border rounded-sm bg-background p-2" value="<?= htmlspecialchars($_POST['price'] ?? $p['price']) ?>" />
        </div>
        <div>
          <label class="block text-sm mb-1">Stock</label>
          <input name="stock" type="number" step="1" min="0" class="w-full border border-border rounded-sm bg-background p-2" value="<?= htmlspecialchars($_POST['stock'] ?? $p['stock']) ?>" />
        </div>
        <div>
          <label class="block text-sm mb-1">Image principale (fichier)</label>
          <div class="border-2 border-dashed border-border rounded-sm bg-background/50 p-3 flex flex-col items-center justify-center text-foreground/60 hover:bg-background/70 transition-colors relative">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mb-1"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
            <div class="text-xs">Glisser-déposer ou cliquer pour choisir</div>
            <input id="image_file" name="image_file" type="file" accept="image/*" class="opacity-0 absolute inset-0 w-full h-full cursor-pointer" />
          </div>
        </div>
        <div class="md:col-span-2">
          <input type="hidden" name="remove_image" id="remove_image" value="0" />
          <div id="main_preview" class="mt-2 <?= empty($p['image_url']) ? 'hidden' : '' ?> relative w-[72px] h-[72px] rounded-sm border border-border overflow-hidden bg-card">
            <img id="main_preview_img" src="<?= htmlspecialchars($p['image_url'] ?? '') ?>" alt="Aperçu" class="w-full h-full object-cover <?= empty($p['image_url']) ? 'hidden' : '' ?>" />
            <button type="button" id="main_preview_clear" class="absolute -top-2 -left-2 w-6 h-6 rounded-full bg-white text-destructive flex items-center justify-center shadow-md" title="Retirer">
              <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
          </div>
        </div>
        <div class="md:col-span-2">
          <label class="block text-sm mb-1">Galerie (plusieurs images)</label>
          <div class="border-2 border-dashed border-border rounded-sm bg-background/50 p-3 flex flex-col items-center justify-center text-foreground/60 hover:bg-background/70 transition-colors relative">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mb-1"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
            <div class="text-xs">Glisser-déposer des images ici ou cliquer pour sélectionner</div>
            <input id="gallery_files" name="gallery_files[]" type="file" accept="image/*" multiple class="opacity-0 absolute inset-0 w-full h-full cursor-pointer" />
          </div>
          <div id="gallery_preview" class="mt-3 flex flex-wrap gap-2"></div>
        </div>
        <div class="md:col-span-2">
          <label class="block text-sm mb-1">Description</label>
          <textarea name="description" class="w-full border border-border rounded-sm bg-background p-2" rows="5" placeholder="Détails produit"><?= htmlspecialchars($_POST['description'] ?? $p['description']) ?></textarea>
        </div>
        <?php $sizes_list = $pdo->query('SELECT id, name FROM sizes WHERE active=1 ORDER BY sort_order ASC, name ASC')->fetchAll(PDO::FETCH_ASSOC); ?>
        <div class="md:col-span-2">
          <label class="block text-sm mb-1">Tailles disponibles (sélection)</label>
          <div class="flex flex-wrap gap-3 mb-3">
            <?php 
              $existing_size_stock = $pdo->prepare('SELECT size_id, stock FROM product_size_stock WHERE product_id = ?');
              $existing_size_stock->execute([$id]);
              $size_stock_map = [];
              foreach ($existing_size_stock->fetchAll(PDO::FETCH_ASSOC) as $row) { $size_stock_map[(int)$row['size_id']] = (int)$row['stock']; }
              $posted_sizes = array_map('intval', $_POST['sizes'] ?? array_keys($size_stock_map));
            ?>
            <?php foreach ($sizes_list as $sz): $sid=(int)$sz['id']; $checked = in_array($sid, $posted_sizes, true); ?>
              <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="sizes[]" value="<?= $sid ?>" <?= $checked ? 'checked' : '' ?> />
                <span class="px-2 py-1 border rounded-sm"><?= htmlspecialchars($sz['name']) ?></span>
              </label>
            <?php endforeach; ?>
          </div>

          <?php $selected_ids = array_map('intval', $_POST['sizes'] ?? array_keys($size_stock_map)); ?>
          <?php if (!empty($selected_ids)): ?>
            <label class="block text-sm mb-1">Stock par taille</label>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
              <?php foreach ($sizes_list as $sz): $sid=(int)$sz['id']; if (!in_array($sid, $selected_ids, true)) continue; $val = $_POST['size_stock'][$sid] ?? ($size_stock_map[$sid] ?? ''); ?>
                <div>
                  <label class="block text-sm mb-1">Stock <?= htmlspecialchars($sz['name']) ?></label>
                  <input name="size_stock[<?= $sid ?>]" type="number" min="0" class="w-full border border-border rounded-sm bg-background p-2" value="<?= htmlspecialchars($val) ?>" />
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
            <?php $posted_tags = array_map('intval', $_POST['tags'] ?? $existing_tag_ids); ?>
            <?php foreach ($all_tags as $t): ?>
              <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="tags[]" value="<?= (int)$t['id'] ?>" <?= in_array((int)$t['id'], $posted_tags, true) ? 'checked' : '' ?> />
                <span style="display:inline-block;padding:2px 6px;border-radius:4px;background:<?= htmlspecialchars($t['color_bg']) ?>;color:<?= htmlspecialchars($t['color_text']) ?>;">
                  <?= htmlspecialchars($t['name']) ?>
                </span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="md:col-span-2 flex flex-col gap-2">
          <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="is_active" <?= ((int)($p['is_active'])===1) ? 'checked' : '' ?> />
            <span>Actif</span>
          </label>
          <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="made_to_order" <?= ((int)($p['made_to_order'] ?? 0)===1) ? 'checked' : '' ?> />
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
// Image preview for edit product (file + gallery link)
(function(){
  var fileInput = document.getElementById('image_file'); // main image uploader
  var mainWrap = document.getElementById('main_preview');
  var mainImg = document.getElementById('main_preview_img');
  var mainClear = document.getElementById('main_preview_clear');
  var removeField = document.getElementById('remove_image');

  function show(src){ if(!src){ hide(); return; } mainImg.src = src; mainWrap.classList.remove('hidden'); }
  function hide(){ mainImg.src=''; mainWrap.classList.add('hidden'); }

  if (fileInput) {
    fileInput.addEventListener('change', function(){
      var f = this.files && this.files[0];
      if(!f){ return; }
      var rdr = new FileReader();
      rdr.onload = function(e){ show(e.target.result); if (removeField) removeField.value='0'; };
      rdr.readAsDataURL(f);
    });
  }
  if (mainClear) {
    mainClear.addEventListener('click', function(){
      if (fileInput) fileInput.value='';
      if (removeField) removeField.value='1';
      hide();
    });
  }
})();

// Gallery preview with existing images and delete capability
(function(){
  var galleryPreview = document.getElementById('gallery_preview');
  var galleryFiles = document.getElementById('gallery_files');
  var existingImages = <?= json_encode($gallery_rows ?? []) ?>;
  var deletedImages = new Set();

  function renderGallery(){
    galleryPreview.innerHTML = '';
    
    // Render existing images
    existingImages.forEach(function(img){
      if(deletedImages.has(img.id)) return;
      var container = document.createElement('div');
      container.className = 'group relative w-[72px] h-[72px] rounded-sm border border-border overflow-hidden bg-card';
      container.setAttribute('data-existing-id', img.id);
      
      var imgEl = document.createElement('img');
      imgEl.src = img.image_url;
      imgEl.className = 'w-full h-full object-cover';
      container.appendChild(imgEl);
      
      var deleteBtn = document.createElement('button');
      deleteBtn.type = 'button';
      deleteBtn.className = 'absolute -top-2 -left-2 w-6 h-6 rounded-full bg-white text-destructive flex items-center justify-center shadow-md';
      deleteBtn.setAttribute('title', 'Supprimer');
      deleteBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';
      
      deleteBtn.addEventListener('click', function(e){
        e.preventDefault();
        if(confirm('Êtes-vous sûr de vouloir supprimer cette image ?')){
          deletedImages.add(img.id);
          var input = document.createElement('input');
          input.type = 'hidden';
          input.name = 'delete_gallery[' + img.id + ']';
          input.value = '1';
          document.querySelector('form').appendChild(input);
          renderGallery();
        }
      });
      container.appendChild(deleteBtn);
      galleryPreview.appendChild(container);
    });
    
    // Render new files
    if(galleryFiles.files){
      Array.from(galleryFiles.files).forEach(function(file, idx){
        var container = document.createElement('div');
        container.className = 'relative w-[72px] h-[72px] rounded-sm border border-border overflow-hidden bg-card';
        container.setAttribute('data-new-file', idx);
        
        var reader = new FileReader();
        reader.onload = function(e){
          var imgEl = document.createElement('img');
          imgEl.src = e.target.result;
          imgEl.className = 'w-full h-full object-cover';
          container.innerHTML = '';
          container.appendChild(imgEl);
        };
        reader.readAsDataURL(file);
        
        var deleteBtn = document.createElement('button');
        deleteBtn.type = 'button';
        deleteBtn.className = 'absolute -top-2 -left-2 w-6 h-6 rounded-full bg-white text-destructive flex items-center justify-center shadow-md';
        deleteBtn.setAttribute('title', 'Retirer');
        deleteBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';
        
        deleteBtn.addEventListener('click', function(e){
          e.preventDefault();
          galleryFiles.value = '';
          renderGallery();
        });
        container.appendChild(deleteBtn);
        galleryPreview.appendChild(container);
      });
    }
  }

  if(galleryFiles){
    galleryFiles.addEventListener('change', renderGallery);
  }

  renderGallery();
})();
// Preview gallery selection thumbnails before submit (optional minimal)
(function(){
  var input = document.getElementById('gallery_files'); var preview = document.getElementById('gallery_preview'); if(!input||!preview) return;
  input.addEventListener('change', function(){
    preview.innerHTML='';
    Array.from(this.files).forEach(function(file, i){
      var rdr = new FileReader();
      rdr.onload = function(e){
        var wrap=document.createElement('div'); wrap.className='relative w-[64px] h-[64px] rounded-sm border border-border overflow-hidden bg-card';
        var im=document.createElement('img'); im.src=e.target.result; im.className='w-full h-full object-cover';
        var x=document.createElement('div'); x.className='absolute -top-2 -left-2 w-5 h-5 rounded-full bg-destructive text-destructive-foreground flex items-center justify-center shadow-md'; x.innerHTML='<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';
        x.addEventListener('click', function(){ var dt=new DataTransfer(); var files=Array.from(input.files); files.splice(i,1); files.forEach(f=>dt.items.add(f)); input.files=dt.files; wrap.remove(); });
        wrap.appendChild(im); wrap.appendChild(x); preview.appendChild(wrap);
      }; rdr.readAsDataURL(file);
    });
  });
})();

// Sortable for gallery list
(function(){
  var list = document.getElementById('sortable');
  if (!list) return;
  var dragging=null;
  list.addEventListener('dragstart', function(e){ dragging=e.target.closest('li'); e.dataTransfer.effectAllowed='move'; });
  list.addEventListener('dragover', function(e){ e.preventDefault(); var target=e.target.closest('li'); if(!dragging||!target||target===dragging)return; var rect=target.getBoundingClientRect(); var next=(e.clientY-rect.top)/(rect.bottom-rect.top)>0.5; list.insertBefore(dragging, next?target.nextSibling:target); });
  list.addEventListener('drop', function(){ Array.from(list.children).forEach(function(li, idx){ var id=li.getAttribute('data-id'); var inp=list.querySelector('input[name="order['+id+']"]'); if(inp) inp.value = idx; }); });
})();
</script>
