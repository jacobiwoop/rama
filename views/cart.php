<?php require_once 'includes/header.php'; ?>

<section class="py-24 bg-background">
  <div class="container mx-auto px-4 max-w-5xl">
    <h1 class="font-display text-3xl font-medium text-foreground mb-8">Votre panier</h1>

    <?php $cart = $_SESSION['cart'] ?? []; $total = 0; ?>

    <?php if (!$cart): ?>
      <p class="font-body text-muted-foreground">Votre panier est vide.</p>
      <div class="mt-6">
        <a href="/ensembles" class="font-body inline-block bg-foreground text-background hover:bg-foreground/90 tracking-widest uppercase text-xs font-semibold py-4 px-8 transition-all">Continuer le shopping</a>
      </div>
    <?php else: ?>
      <div class="space-y-6">
        <?php foreach ($cart as $item): $line = $item['price'] * $item['qty']; $total += $line; ?>
          <div class="border border-border p-4 bg-card">
            <div class="flex items-center justify-between gap-4">
              <div>
                <div class="font-body font-semibold text-foreground"><?= htmlspecialchars($item['name']) ?></div>
              </div>
              <div class="font-body font-semibold text-foreground"><?= number_format($line, 2, ',', ' ') ?> €</div>
            </div>
            <div class="mt-3 flex items-center justify-between gap-3">
              <form action="/update-cart" method="POST" class="flex items-center gap-2">
                <input type="hidden" name="product_id" value="<?= htmlspecialchars($item['id']) ?>">
                <input type="hidden" name="return_to" value="/cart">
                <label class="text-sm text-muted-foreground">Qté</label>
                <input type="number" min="0" name="qty" value="<?= (int)$item['qty'] ?>" class="w-20 px-3 py-2 border border-border bg-background text-foreground">
                <button class="font-body text-xs uppercase font-semibold px-4 py-2 border border-border text-foreground hover:bg-foreground/5" type="submit">Mettre à jour</button>
              </form>
              <form action="/remove-from-cart" method="POST">
                <input type="hidden" name="product_id" value="<?= htmlspecialchars($item['id']) ?>">
                <input type="hidden" name="return_to" value="/cart">
                <button class="font-body text-xs uppercase font-semibold px-4 py-2 border border-border text-foreground hover:bg-foreground/5" type="submit">Supprimer</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="mt-8 flex items-center justify-between">
        <div class="text-muted-foreground">Frais de livraison calculés à l'étape suivante.</div>
        <div class="font-display text-xl">Total: <?= number_format($total, 2, ',', ' ') ?> €</div>
      </div>

      <div class="mt-8 flex gap-3">
        <a href="/" class="font-body inline-block border-2 border-foreground/30 text-foreground hover:border-foreground hover:bg-foreground/5 tracking-widest uppercase text-xs font-semibold py-4 px-8 transition-all">Continuer vos achats</a>
        <form action="/remove-from-cart" method="POST">
          <input type="hidden" name="product_id" value="__clear_all__">
          <button name="clear" value="1" class="font-body inline-block border-2 border-foreground/30 text-foreground hover:border-foreground hover:bg-foreground/5 tracking-widest uppercase text-xs font-semibold py-4 px-8 transition-all" type="submit">Vider le panier</button>
        </form>
        <a href="/checkout" class="font-body inline-block bg-foreground text-background hover:bg-foreground/90 tracking-widest uppercase text-xs font-semibold py-4 px-8 transition-all">Passer la commande</a>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
