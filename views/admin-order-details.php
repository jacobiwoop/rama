<?php
require_once __DIR__ . '/../lib/sqlite.php';
$pdo = db();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id<=0) { echo 'Commande introuvable.'; return; }
$o = $pdo->prepare('SELECT id, customer_name, customer_email, customer_phone, total, status, created_at FROM orders WHERE id = ?');
$o->execute([$id]);
$order = $o->fetch(PDO::FETCH_ASSOC);
if (!$order) { echo 'Commande introuvable.'; return; }
$rows = $pdo->prepare('SELECT product_name, unit_price, qty, line_total FROM order_items WHERE order_id = ?');
$rows->execute([$id]);
$items = $rows->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="space-y-2">
  <div><strong>#<?= (int)$order['id'] ?></strong> — <?= htmlspecialchars($order['created_at']) ?></div>
  <div>Client: <?= htmlspecialchars($order['customer_name']) ?> — <?= htmlspecialchars($order['customer_email']) ?> — <?= htmlspecialchars($order['customer_phone']) ?></div>
  <div>Statut: <?= htmlspecialchars($order['status']) ?></div>
  <div class="border-t border-border pt-2">
    <table class="w-full text-sm">
      <thead class="bg-card"><tr><th class="p-2 text-left">Produit</th><th class="p-2 text-left">PU</th><th class="p-2 text-left">Qté</th><th class="p-2 text-left">Total</th></tr></thead>
      <tbody>
      <?php foreach ($items as $it): ?>
        <tr><td class="p-2 border-b border-border"><?= htmlspecialchars($it['product_name']) ?></td><td class="p-2 border-b border-border"><?= number_format((float)$it['unit_price'], 2, ',', ' ') ?> €</td><td class="p-2 border-b border-border"><?= (int)$it['qty'] ?></td><td class="p-2 border-b border-border"><?= number_format((float)$it['line_total'], 2, ',', ' ') ?> €</td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <div class="text-right mt-2">Total: <strong><?= number_format((float)$order['total'], 2, ',', ' ') ?> €</strong></div>
  </div>
</div>
