<?php
require_once __DIR__ . '/../lib/sqlite.php';
$pdo = db();
$cfg = file_exists(__DIR__.'/../config.php') ? include __DIR__.'/../config.php' : [];
$ADMIN_PATH = $cfg['admin_path'] ?? '/tower-mediaforester';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id<=0) { http_response_code(400); echo '<section class="pt-24 pb-10"><div class="container mx-auto px-4">ID produit manquant.</div></section>'; return; }
$p = $pdo->prepare('SELECT id, name FROM products WHERE id = ?'); $p->execute([$id]); $prod = $p->fetch(PDO::FETCH_ASSOC);
if (!$prod) { http_response_code(404); echo '<section class="pt-24 pb-10"><div class="container mx-auto px-4">Produit introuvable.</div></section>'; return; }

$errors = [];$message=null;
if ($_SERVER['REQUEST_METHOD']==='POST'){
  if (isset($_POST['save_order'])) {
    // Update sort order
    $orders = $_POST['order'] ?? [];
    foreach ($orders as $imgId => $ord){
      $pdo->prepare('UPDATE products_images SET sort_order = ?, created_at = created_at WHERE id = ? AND product_id = ?')->execute([(int)$ord,(int)$imgId,$id]);
    }
    $message = 'Ordre mis à jour';
  }
  if (isset($_POST['delete'])) {
    $del = $_POST['delete'] ?? [];
    foreach ($del as $imgId => $on) {
      $pdo->prepare('DELETE FROM products_images WHERE id = ? AND product_id = ?')->execute([(int)$imgId,$id]);
    }
    $message = 'Images supprimées';
  }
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
    $message = 'Images ajoutées';
  }
}

$rows = $pdo->prepare('SELECT id, image_url, sort_order FROM products_images WHERE product_id = ? ORDER BY sort_order ASC, id ASC');
$rows->execute([$id]);
$list = $rows->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="pt-24 pb-10">
  <div class="container mx-auto px-4">
    <div class="flex items-center justify-between mb-5">
      <h2 class="font-display text-2xl text-foreground flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
        <span>Images — <?= htmlspecialchars($prod['name']) ?></span>
      </h2>
      <a href="<?= htmlspecialchars($ADMIN_PATH) ?>/produits/modifier?id=<?= (int)$id ?>" class="px-3 py-2 rounded-sm border border-border hover:bg-background">Retour au produit</a>
    </div>

    <?php if (!empty($message)): ?>
      <div class="mb-4 p-3 rounded-sm border border-border bg-background/80 text-foreground/80"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="bg-background/60 border border-border rounded-sm p-4">
      <div class="mb-4">
        <label class="block text-sm mb-1">Ajouter des images</label>
        <div class="border-2 border-dashed border-border rounded-sm bg-background/50 p-3 flex flex-col items-center justify-center text-foreground/60 hover:bg-background/70 transition-colors">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mb-1"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
          <div class="text-xs">Glisser-déposer des images ici ou cliquer pour sélectionner</div>
          <input name="gallery_files[]" type="file" accept="image/*" multiple class="opacity-0 absolute inset-0 w-full h-full cursor-pointer" />
        </div>
      </div>

      <div class="mb-4">
        <div class="text-sm font-medium mb-2">Galerie</div>
        <?php if (!$list): ?>
          <div class="text-foreground/60 text-sm">Aucune image.</div>
        <?php else: ?>
          <ul id="sortable" class="flex flex-wrap gap-2">
            <?php foreach ($list as $it): ?>
              <li class="group relative w-[90px] h-[90px] rounded-sm border border-border overflow-hidden bg-card" draggable="true" data-id="<?= (int)$it['id'] ?>">
                <img src="<?= htmlspecialchars($it['image_url']) ?>" class="w-full h-full object-cover" />
                <input type="hidden" name="order[<?= (int)$it['id'] ?>]" value="<?= (int)$it['sort_order'] ?>" />
                <label class="absolute -top-2 -left-2 w-6 h-6 rounded-full bg-destructive text-destructive-foreground flex items-center justify-center shadow-md cursor-pointer">
                  <input type="checkbox" name="delete[<?= (int)$it['id'] ?>]" value="1" class="sr-only" />
                  <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </label>
                <div class="absolute bottom-0 left-0 right-0 bg-background/60 text-foreground/80 text-[10px] py-0.5 px-1 opacity-0 group-hover:opacity-100 transition">Glissez pour trier</div>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>

      <div class="flex justify-end gap-2">
        <button name="save_order" value="1" class="px-3 py-2 rounded-sm border border-border hover:bg-background flex items-center gap-1">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M3 12h18"/><path d="M3 18h18"/></svg>
          <span>Enregistrer l'ordre</span>
        </button>
        <button name="delete_selected" value="1" class="px-3 py-2 rounded-sm border border-destructive text-destructive hover:bg-destructive/10 flex items-center gap-1">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M14 10a2 2 0 0 0-4 0"/></svg>
          <span>Supprimer la sélection</span>
        </button>
      </div>
    </form>
  </div>
</section>
<script>
// Simple sortable using drag & drop
(function(){
  var list = document.getElementById('sortable');
  if (!list) return;
  var dragging=null;
  list.addEventListener('dragstart', function(e){ dragging=e.target.closest('li'); e.dataTransfer.effectAllowed='move'; });
  list.addEventListener('dragover', function(e){ e.preventDefault(); var target=e.target.closest('li'); if(!dragging||!target||target===dragging)return; var rect=target.getBoundingClientRect(); var next=(e.clientY-rect.top)/(rect.bottom-rect.top)>0.5; list.insertBefore(dragging, next?target.nextSibling:target); });
  list.addEventListener('drop', function(){ Array.from(list.children).forEach(function(li, idx){ var id=li.getAttribute('data-id'); var inp=li.querySelector('input[name^="order"]'); if(inp) inp.value = idx; }); });
})();
</script>
