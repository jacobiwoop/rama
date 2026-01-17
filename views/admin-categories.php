<?php 
require_once 'includes/admin-header.php';
require_once __DIR__ . '/../lib/sqlite.php';
$pdo = db();

// Handle POST actions: add, update, delete
$errors = [];
$message = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $id = isset($_POST['id']) ? (int)$_POST['id'] : null;
    $description = trim($_POST['description'] ?? '');
    $image_url = '';
    $sort_order = isset($_POST['sort_order']) ? (int)$_POST['sort_order'] : 0;

    // Handle image upload
    if (!empty($_FILES['category_image']) && $_FILES['category_image']['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES['category_image']['tmp_name'];
        $nameOrig = basename($_FILES['category_image']['name']);
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmp);
        $allowed = ['image/jpeg'=>'.jpg','image/png'=>'.png','image/webp'=>'.webp','image/gif'=>'.gif'];
        if (!isset($allowed[$mime])) {
            $errors[] = 'Format d\'image non supporté (jpeg, png, webp, gif)';
        } else {
            $uploadsDir = __DIR__ . '/../uploads/categories';
            if (!is_dir($uploadsDir)) { mkdir($uploadsDir, 0777, true); }
            $base = pathinfo($nameOrig, PATHINFO_FILENAME);
            $ext = $allowed[$mime];
            $safe = preg_replace('~[^a-zA-Z0-9_-]+~','-', $base);
            $filename = $safe . '-' . substr(sha1(uniqid('', true)),0,8) . $ext;
            $destPath = $uploadsDir . '/' . $filename;
            if (move_uploaded_file($tmp, $destPath)) {
                $image_url = '/uploads/categories/' . $filename;
            } else {
                $errors[] = "Échec de l'upload de l'image";
            }
        }
    } else if ($action === 'update' && $id) {
        // Si update sans upload, garder l'image existante
        $cat = $pdo->prepare("SELECT image_url FROM categories WHERE id = ?");
        $cat->execute([$id]);
        $existing = $cat->fetch(PDO::FETCH_ASSOC);
        $image_url = $existing['image_url'] ?? '';
    }

    if ($action !== 'delete') {
        if ($name === '') { $errors[] = 'Le nom de la catégorie est requis.'; }
    } else if (!$id) {
        $errors[] = 'ID manquant pour la suppression.';
    }

    if (!$errors) {
        try {
            if ($action === 'create') {
                $slug = slugify($name);
                $stmt = $pdo->prepare('INSERT INTO categories (name, slug, description, image_url, sort_order, created_at, updated_at) VALUES (?, ?, ?, ?, ?, datetime("now"), datetime("now"))');
                $stmt->execute([$name, $slug, $description, $image_url, $sort_order]);
                $message = 'Catégorie ajoutée avec succès.';
            } elseif ($action === 'update' && $id) {
                $slug = slugify($name);
                $stmt = $pdo->prepare('UPDATE categories SET name = ?, slug = ?, description = ?, image_url = ?, sort_order = ?, updated_at = datetime("now") WHERE id = ?');
                $stmt->execute([$name, $slug, $description, $image_url, $sort_order, $id]);
                $message = 'Catégorie mise à jour.';
            } elseif ($action === 'delete' && $id) {
                $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
                $stmt->execute([$id]);
                $message = 'Catégorie supprimée.';
            }
        } catch (PDOException $e) {
            if (str_contains($e->getMessage(), 'UNIQUE')) {
                $errors[] = 'Ce nom/slug existe déjà.';
            } else {
                $errors[] = 'Erreur: ' . htmlspecialchars($e->getMessage());
            }
        }
    }
}

// Fetch categories
$rows = $pdo->query('SELECT id, name, slug, description, image_url, sort_order, created_at, updated_at FROM categories ORDER BY sort_order ASC, id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="pt-24 pb-10">
  <div class="container mx-auto px-4">
    <div class="flex items-center justify-between mb-4">
      <h2 class="font-display text-2xl text-foreground flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8V21H3V3H14"/><path d="M21 8H14V3"/></svg>
        <span>Catégories</span>
      </h2>
      <button id="btn-open-create" class="px-3 py-2 rounded-sm bg-foreground text-background text-sm font-semibold hover:opacity-90">Ajouter</button>
    </div>

    <?php if (!empty($message)): ?>
      <div id="toast_cat" class="fixed top-16 right-4 z-[60] px-4 py-2 rounded-sm bg-foreground text-background shadow-soft"><?= htmlspecialchars($message) ?></div>
      <script>setTimeout(function(){ var t=document.getElementById('toast_cat'); if(t){ t.style.opacity='0'; t.style.transition='opacity 400ms'; setTimeout(function(){ t.remove(); }, 450); }}, 1800);</script>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
      <div class="mb-4 p-3 rounded-sm border border-destructive text-destructive-foreground bg-destructive/10">
        <ul style="margin:0;padding-left:18px;">
          <?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="space-y-3">
        <thead class="bg-card text-card-foreground">
          <tr>
            <th class="text-left p-3 border-b border-border">Ordre</th>
            <th class="text-left p-3 border-b border-border">Nom</th>
            <th class="text-left p-3 border-b border-border">Slug</th>
            <th class="text-left p-3 border-b border-border">Description</th>
            <th class="text-left p-3 border-b border-border">Image</th>
            <th class="text-left p-3 border-b border-border">Créé</th>
            <th class="text-left p-3 border-b border-border">MAJ</th>
            <th class="text-left p-3 border-b border-border">Actions</th>
          </tr>
        </thead>
        <tbody>
        </tbody>
      </table>
    </div>

    <div class="space-y-3">
      <?php if (!$rows): ?>
        <div class="p-4 text-foreground/60 border border-border rounded-sm bg-background/60">Aucune catégorie.</div>
      <?php else: foreach ($rows as $r): ?>
        <div class="border border-border rounded-sm bg-background/60 hover:bg-background/80 transition-colors">
          <div class="p-3 sm:p-4 flex gap-3 sm:gap-4 items-start">
            <div class="w-[72px] h-[72px] bg-card border border-border rounded-sm overflow-hidden flex-shrink-0">
              <?php if (!empty($r['image_url'])): ?>
                <img src="<?= htmlspecialchars($r['image_url']) ?>" alt="" style="width:100%;height:100%;object-fit:cover;" />
              <?php else: ?>
                <div class="w-full h-full flex items-center justify-center text-foreground/30 text-xs">Aperçu</div>
              <?php endif; ?>
            </div>
            <div class="flex-1 min-w-0">
              <div class="flex flex-wrap items-center gap-2 mb-1">
                <div class="font-medium text-foreground truncate"><?= htmlspecialchars($r['name']) ?></div>
                <div class="text-xs text-foreground/60">• Ordre: <?= (int)($r['sort_order'] ?? 0) ?></div>
                <div class="text-xs text-foreground/60">• Slug: <?= htmlspecialchars($r['slug']) ?></div>
              </div>
              <div class="text-sm text-foreground/70 line-clamp-2" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;" title="<?= htmlspecialchars($r['description'] ?? '') ?>"><?= htmlspecialchars($r['description'] ?? '') ?></div>
              <div class="mt-2 flex flex-wrap items-center gap-3 text-sm text-foreground/70">
                <div class="text-foreground/60">Créé: <?= htmlspecialchars($r['created_at']) ?></div>
                <div class="text-foreground/60">MAJ: <?= htmlspecialchars($r['updated_at']) ?></div>
              </div>
              <div class="mt-3 flex flex-wrap gap-2">
                <button class="btn-edit px-2 py-1 rounded-sm border border-border hover:bg-background"
                        data-id="<?= (int)$r['id'] ?>"
                        data-name="<?= htmlspecialchars($r['name']) ?>"
                        data-description="<?= htmlspecialchars($r['description'] ?? '') ?>"
                        data-image_url="<?= htmlspecialchars($r['image_url'] ?? '') ?>"
                        data-sort_order="<?= (int)($r['sort_order'] ?? 0) ?>"
                >Modifier</button>
                <form method="post" style="display:inline" onsubmit="return confirm('Supprimer cette catégorie ?');">
                  <input type="hidden" name="action" value="delete" />
                  <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
                  <button class="px-2 py-1 rounded-sm border border-destructive text-destructive hover:bg-destructive/10">Supprimer</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>

<!-- Modal simple pour créer / modifier -->
<div id="cat-modal" style="display:none" class="fixed inset-0 z-[60] flex items-center justify-center">
  <div class="absolute inset-0 bg-black/40" data-close></div>
  <div class="relative z-10 w-[90%] max-w-md rounded-sm border border-border bg-background p-4 shadow-soft">
    <div class="flex items-center justify-between mb-3">
      <h3 id="cat-modal-title" class="font-display text-lg">Ajouter une catégorie</h3>
      <button class="p-2" data-close aria-label="Fermer">✕</button>
    </div>
    <form method="post" enctype="multipart/form-data" autocomplete="off">
      <input type="hidden" name="action" value="create" id="cat-action" />
      <input type="hidden" name="id" id="cat-id" />
      <div class="mb-3">
        <label class="block text-sm mb-1">Nom</label>
        <input name="name" id="cat-name" class="w-full border border-border rounded-sm bg-background p-2" placeholder="Ex: Abayas" />
      </div>
      <div class="mb-3">
        <label class="block text-sm mb-1">Description</label>
        <textarea name="description" id="cat-description" class="w-full border border-border rounded-sm bg-background p-2" rows="3" placeholder="Courte description"></textarea>
      </div>
      <div class="mb-3">
        <label class="block text-sm mb-1">Image</label>
        <div class="border-2 border-dashed border-border rounded-sm bg-background/50 p-3 flex flex-col items-center justify-center text-foreground/60 hover:bg-background/70 transition-colors relative">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mb-1"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
          <div class="text-xs">Glisser-déposer ou cliquer pour choisir</div>
          <input id="cat-image-file" name="category_image" type="file" accept="image/*" class="opacity-0 absolute inset-0 w-full h-full cursor-pointer" />
        </div>
        <p class="text-xs text-muted-foreground mt-1">Formats: jpg, png, webp, gif</p>
        <div id="cat-image-preview" class="mt-2 hidden">
          <div class="text-xs text-foreground/70 mb-1">Aperçu:</div>
          <img id="cat-image-preview-img" src="" alt="Aperçu" style="max-width:150px;max-height:150px;border-radius:4px;border:1px solid var(--border);" />
        </div>
      </div>
      <div class="mb-4">
        <label class="block text-sm mb-1">Ordre d'affichage</label>
        <input type="number" name="sort_order" id="cat-sort-order" class="w-32 border border-border rounded-sm bg-background p-2" value="0" />
      </div>
      <div class="flex justify-end gap-2">
        <button type="button" class="px-3 py-2 border border-border rounded-sm" data-close>Annuler</button>
        <button type="submit" class="px-3 py-2 rounded-sm bg-foreground text-background font-semibold">Enregistrer</button>
      </div>
    </form>
  </div>
</div>

<script>
(function(){
  var modal = document.getElementById('cat-modal');
  var btnOpen = document.getElementById('btn-open-create');
  var btnCloses = modal.querySelectorAll('[data-close]');
  var title = document.getElementById('cat-modal-title');
  var action = document.getElementById('cat-action');
  var fieldId = document.getElementById('cat-id');
  var fieldName = document.getElementById('cat-name');
  var fieldDesc = document.getElementById('cat-description');
  var fieldImgFile = document.getElementById('cat-image-file');
  var fieldOrder = document.getElementById('cat-sort-order');
  var previewDiv = document.getElementById('cat-image-preview');
  var previewImg = document.getElementById('cat-image-preview-img');

  function openCreate(){
    title.textContent = 'Ajouter une catégorie';
    action.value = 'create';
    fieldId.value = '';
    fieldName.value = '';
    fieldDesc.value = '';
    fieldImgFile.value = '';
    previewDiv.style.display = 'none';
    fieldOrder.value = 0;
    modal.style.display = 'flex';
  }
  function openEditFrom(btn){
    title.textContent = 'Modifier la catégorie';
    action.value = 'update';
    fieldId.value = btn.dataset.id || '';
    fieldName.value = btn.dataset.name || '';
    fieldDesc.value = btn.dataset.description || '';
    fieldImgFile.value = '';
    if (btn.dataset.image_url) {
      previewImg.src = btn.dataset.image_url;
      previewDiv.style.display = 'block';
    } else {
      previewDiv.style.display = 'none';
    }
    fieldOrder.value = btn.dataset.sort_order || 0;
    modal.style.display = 'flex';
  }
  function close(){ modal.style.display = 'none'; }

  // File input change preview
  fieldImgFile.addEventListener('change', function(e){
    if (this.files && this.files[0]) {
      var reader = new FileReader();
      reader.onload = function(event){
        previewImg.src = event.target.result;
        previewDiv.style.display = 'block';
      };
      reader.readAsDataURL(this.files[0]);
    }
  });

  btnOpen.addEventListener('click', openCreate);
  btnCloses.forEach(function(b){ b.addEventListener('click', close); });
  document.addEventListener('keydown', function(e){ if(e.key==='Escape') close(); });
  modal.addEventListener('click', function(e){ if(e.target === modal || e.target.hasAttribute('data-close')) close(); });

  document.querySelectorAll('.btn-edit').forEach(function(btn){
    btn.addEventListener('click', function(){
      openEditFrom(this);
    });
  });
})();
</script>

<?php require_once 'includes/admin-footer.php'; ?>
