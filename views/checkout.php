<?php require_once 'includes/header.php'; ?>
<?php
$cart = $_SESSION['cart'] ?? [];
$total = 0; foreach ($cart as $it) { $total += ((float)$it['price']) * ((int)$it['qty']); }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  if ($name === '') $errors[] = 'Le nom est requis.';
  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';
  if ($phone === '' || !preg_match('~^[0-9 +().-]{6,}$~', $phone)) $errors[] = 'Numéro de téléphone invalide.';
  if (!$cart) $errors[] = 'Votre panier est vide.';
  if (!$errors) {
    $_SESSION['pending_order'] = [
      'name' => $name,
      'email' => $email,
      'phone' => $phone,
      'items' => $cart,
      'total' => $total,
      'created_at' => date('c')
    ];
    header('Location: /payment');
    exit;
  }
}
?>
<section class="py-24 bg-background">
  <div class="container mx-auto px-4 max-w-3xl">
    <h1 class="font-display text-3xl font-medium text-foreground mb-6">Validation de la commande</h1>
    <?php if (!empty($errors)): ?>
      <div class="mb-4 p-3 rounded-sm border border-destructive text-destructive-foreground bg-destructive/10">
        <ul style="margin:0;padding-left:18px;">
          <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="border border-border bg-card p-4 rounded-sm">
      <form method="post" class="grid grid-cols-1 gap-4">
        <div>
          <label class="block text-sm mb-1">Nom complet</label>
          <input name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" class="w-full px-3 py-2 border border-border bg-background text-foreground" required />
        </div>
        <div>
          <label class="block text-sm mb-1">Email</label>
          <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" class="w-full px-3 py-2 border border-border bg-background text-foreground" required />
        </div>
        <div>
          <label class="block text-sm mb-1">Téléphone</label>
          <input name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" class="w-full px-3 py-2 border border-border bg-background text-foreground" placeholder="ex: 06 12 34 56 78" required />
        </div>
        <div class="text-sm text-foreground/70">Total: <strong><?= number_format($total, 2, ',', ' ') ?> €</strong></div>
        <div class="flex gap-2">
          <a href="/cart" class="px-4 py-2 border border-border">Retour au panier</a>
          <button type="submit" class="px-4 py-2 bg-foreground text-background">Continuer vers le paiement</button>
        </div>
      </form>
    </div>
  </div>
</section>
<?php require_once 'includes/footer.php'; ?>
