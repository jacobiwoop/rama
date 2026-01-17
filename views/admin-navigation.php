<?php
require_once __DIR__ . '/../lib/sqlite.php';
$pdo = db();
$cats = $pdo->query('SELECT id, name, slug FROM categories ORDER BY name ASC')->fetchAll(PDO::FETCH_ASSOC);
// Load current selections
$map = [];
$rs = $pdo->query('SELECT category_id, label, active FROM navbar_categories');
foreach (($rs? $rs->fetchAll(PDO::FETCH_ASSOC):[]) as $r){ $map[(int)$r['category_id']] = $r; }
$show_new = (int)($pdo->query("SELECT value FROM settings WHERE key='nav_show_new'")->fetchColumn() ?: 1);
$errors=[];$message=null;
if ($_SERVER['REQUEST_METHOD']==='POST'){
  // save selections
  $actives = $_POST['active'] ?? [];
  $labels = $_POST['label'] ?? [];
  $show_new = isset($_POST['show_new']) ? 1 : 0;
  $pdo->prepare("REPLACE INTO settings (key,value) VALUES ('nav_show_new', ?)")->execute([(string)$show_new]);
  // upsert for each category
  $up = $pdo->prepare('REPLACE INTO navbar_categories (category_id, label, active) VALUES (?, ?, ?)');
  foreach ($cats as $c){
    $cid = (int)$c['id'];
    $label = trim($labels[$cid] ?? '');
    $active = isset($actives[$cid]) ? 1 : 0;
    $up->execute([$cid, $label, $active]);
  }
  $message = 'Navigation mise à jour';
  // reload map
  $map = [];
  $rs = $pdo->query('SELECT category_id, label, active FROM navbar_categories');
  foreach (($rs? $rs->fetchAll(PDO::FETCH_ASSOC):[]) as $r){ $map[(int)$r['category_id']] = $r; }
}
?>
<?php require_once 'includes/admin-header.php'; ?>
<section class="pt-24 pb-10">
  <div class="container mx-auto px-4 max-w-3xl">
    <h2 class="font-display text-2xl text-foreground mb-4">Navigation — catégories</h2>
    <?php if (!empty($message)): ?><div class="mb-4 p-3 border border-border bg-card rounded-sm text-foreground/80"><?= htmlspecialchars($message) ?></div><?php endif; ?>
    <form method="post" class="space-y-4">
      <div class="p-4 border border-border bg-background rounded-sm">
        <label class="inline-flex items-center gap-2"><input type="checkbox" name="show_new" <?= $show_new? 'checked':'' ?> /> Afficher “Nouveautés”</label>
      </div>
      <div class="p-4 border border-border bg-background rounded-sm">
        <div class="text-sm text-foreground/70 mb-2">Sélectionnez les catégories à afficher (ordre alphabétique). Les catégories en surplus iront dans “Plus”.</div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
          <?php foreach ($cats as $c): $cur=$map[(int)$c['id']] ?? ['label'=>'','active'=>0]; ?>
            <div class="border border-border rounded-sm p-3 bg-card">
              <label class="inline-flex items-center gap-2 mb-2"><input type="checkbox" name="active[<?= (int)$c['id'] ?>]" <?= ((int)$cur['active']===1)?'checked':'' ?> /> <?= htmlspecialchars($c['name']) ?></label>
              <div>
                <label class="block text-xs mb-1">Libellé (optionnel)</label>
                <input type="text" name="label[<?= (int)$c['id'] ?>]" value="<?= htmlspecialchars($cur['label'] ?? '') ?>" class="w-full border border-border bg-background rounded-sm p-2" placeholder="Libellé personnalisé" />
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="flex justify-end">
        <button class="px-3 py-2 bg-foreground text-background rounded-sm">Enregistrer</button>
      </div>
    </form>
  </div>
</section>
<?php require_once 'includes/footer.php'; ?>
