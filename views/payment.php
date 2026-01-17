<?php require_once 'includes/header.php'; ?>
<?php
require_once __DIR__ . '/../lib/sqlite.php';
$pdo = db();
$order = $_SESSION['pending_order'] ?? null;
if (!$order) { header('Location: /cart'); exit; }
$items = $order['items']; $total = $order['total'];
$simulated = $_POST['simulate'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if ($simulated === 'success') {
    // Persist order in DB
    $stmt = $pdo->prepare('INSERT INTO orders (customer_name, customer_email, customer_phone, total, status, created_at) VALUES (?, ?, ?, ?, ?, datetime("now"))');
    $stmt->execute([$order['name'], $order['email'], $order['phone'], $order['total'], 'paid']);
    $oid = (int)$pdo->lastInsertId();
    $ins = $pdo->prepare('INSERT INTO order_items (order_id, product_name, unit_price, qty, line_total) VALUES (?, ?, ?, ?, ?)');
    foreach ($order['items'] as $it) {
      $u = (float)$it['price']; $q = (int)$it['qty']; $lt = $u*$q;
      $ins->execute([$oid, $it['name'], $u, $q, $lt]);
    }
    $_SESSION['last_order'] = $order + ['id'=>$oid];
    $_SESSION['cart'] = [];
    unset($_SESSION['pending_order']);
    header('Location: /payment?status=success');
    exit;
  } elseif ($simulated === 'fail') {
    header('Location: /payment?status=failed');
    exit;
  }
}
$status = $_GET['status'] ?? '';
?>
<section class="py-24 bg-background">
  <div class="container mx-auto px-4 max-w-3xl">
    <h1 class="font-display text-3xl font-medium text-foreground mb-6">Paiement</h1>

    <?php if ($status === 'success'): ?>
      <div class="mb-6 p-4 border border-border bg-card rounded-sm">
        <div class="text-foreground font-semibold mb-2">Paiement simulé: succès ✅</div>
        <div class="text-foreground/70">Merci <?= htmlspecialchars($_SESSION['last_order']['name'] ?? '') ?>. Votre commande a été enregistrée.</div>
      </div>
      <a href="/" class="px-4 py-2 bg-foreground text-background">Retour à l'accueil</a>
    <?php elseif ($status === 'failed'): ?>
      <div class="mb-6 p-4 border border-destructive bg-destructive/10 rounded-sm">
        <div class="text-destructive font-semibold mb-2">Paiement simulé: échec ❌</div>
        <div class="text-foreground/70">Veuillez réessayer ou vérifier vos informations.</div>
      </div>
      <a href="/payment" class="px-4 py-2 border border-border">Réessayer</a>
    <?php else: ?>
      <div class="mb-4 p-4 border border-border bg-card rounded-sm">
        <div class="text-foreground font-semibold mb-2">Récapitulatif</div>
        <ul class="text-foreground/80 mb-2">
          <?php foreach ($items as $it): ?>
            <li><?= htmlspecialchars($it['name']) ?> × <?= (int)$it['qty'] ?> — <?= number_format(((float)$it['price']) * ((int)$it['qty']), 2, ',', ' ') ?> €</li>
          <?php endforeach; ?>
        </ul>
        <div>Total: <strong><?= number_format($total, 2, ',', ' ') ?> €</strong></div>
      </div>
      <form method="post" class="flex gap-2">
        <button name="simulate" value="success" class="px-4 py-2 bg-foreground text-background">Simuler un paiement réussi</button>
        <button name="simulate" value="fail" class="px-4 py-2 border border-border">Simuler un échec</button>
      </form>
    <?php endif; ?>
  </div>
</section>
<?php require_once 'includes/footer.php'; ?>
