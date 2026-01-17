<?php
require_once __DIR__ . '/../lib/sqlite.php';
$pdo = db();

// Load products (active only for selection)
$products = $pdo->query('SELECT id, name FROM products WHERE is_active = 1 ORDER BY name ASC')->fetchAll(PDO::FETCH_ASSOC);

// Handle save
$message = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $slots = [1 => null, 2 => null, 3 => null];
  foreach ($slots as $i => $_) {
    $val = isset($_POST['slot'.$i]) && $_POST['slot'.$i] !== '' ? (int)$_POST['slot'.$i] : null;
    $slots[$i] = $val;
  }
  $stmt = $pdo->prepare('REPLACE INTO featured_products (slot, product_id, updated_at) VALUES (?, ?, datetime("now"))');
  foreach ($slots as $i => $pid) {
    $stmt->execute([$i, $pid]);
  }
  $message = 'Produits phares enregistrés';
}

// Read current selections
$current = [];
foreach ([1,2,3] as $i) {
  $current[$i] = $pdo->prepare('SELECT product_id FROM featured_products WHERE slot = ?');
  $current[$i]->execute([$i]);
  $current[$i] = (int)($current[$i]->fetchColumn() ?: 0);
}
?>

<section class="pt-24 pb-10">
  <div class="container mx-auto px-4">
    <div class="flex items-center justify-between mb-4">
      <h2 class="font-display text-2xl text-foreground">Produits phares</h2>
      <a href="<?= htmlspecialchars(($GLOBALS['ADMIN_PATH'] ?? (include __DIR__.'/../config.php')['admin_path'] ?? '/tower-mediaforester')) ?>/produits" class="px-3 py-2 rounded-sm border border-border hover:bg-background">Retour aux produits</a>
    </div>

    <?php if (!empty($message)): ?>
      <div id="toast_feat" class="fixed top-16 right-4 z-[60] px-4 py-2 rounded-sm bg-foreground text-background shadow-soft"><?= htmlspecialchars($message) ?></div>
      <script>setTimeout(function(){ var t=document.getElementById('toast_feat'); if(t){ t.style.opacity='0'; t.style.transition='opacity 400ms'; setTimeout(function(){ t.remove(); }, 450); }}, 1800);</script>
    <?php endif; ?>

    <form method="post" class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <?php foreach ([1,2,3] as $i): ?>
      <div class="border border-border rounded-sm p-4">
        <div class="font-body text-sm uppercase tracking-wider mb-2">Slot <?= $i ?></div>
        <select name="slot<?= $i ?>" class="w-full border border-border rounded-sm bg-background p-2">
          <option value="">—</option>
          <?php foreach ($products as $p): ?>
            <option value="<?= (int)$p['id'] ?>" <?= $current[$i] === (int)$p['id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php endforeach; ?>

      <div class="md:col-span-3 flex justify-end gap-2">
        <button type="submit" class="px-3 py-2 rounded-sm bg-foreground text-background font-semibold">Enregistrer</button>
      </div>
    </form>
  </div>
</section>
