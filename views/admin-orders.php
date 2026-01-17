<?php
require_once __DIR__ . '/../lib/sqlite.php';
$pdo = db();
$orders = $pdo->query('SELECT id, customer_name, customer_email, customer_phone, total, status, created_at FROM orders ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<?php require_once 'includes/admin-header.php'; ?>
<section class="pt-24 pb-10">
  <div class="container mx-auto px-4">
    <div class="flex items-center justify-between mb-4">
      <h2 class="font-display text-2xl text-foreground">Commandes</h2>
    </div>

    <div class="border border-border rounded-sm overflow-hidden">
      <table class="w-full text-sm">
        <thead class="bg-card">
          <tr>
            <th class="p-3 text-left border-b border-border">#</th>
            <th class="p-3 text-left border-b border-border">Client</th>
            <th class="p-3 text-left border-b border-border">Email</th>
            <th class="p-3 text-left border-b border-border">Téléphone</th>
            <th class="p-3 text-left border-b border-border">Total</th>
            <th class="p-3 text-left border-b border-border">Statut</th>
            <th class="p-3 text-left border-b border-border">Date</th>
            <th class="p-3 text-left border-b border-border">Détails</th>
          </tr>
        </thead>
        <tbody>
        <?php if (!$orders): ?>
          <tr><td colspan="8" class="p-3 text-foreground/60">Aucune commande.</td></tr>
        <?php else: foreach ($orders as $o): ?>
          <tr class="hover:bg-background/60">
            <td class="p-3 border-b border-border"><?= (int)$o['id'] ?></td>
            <td class="p-3 border-b border-border"><?= htmlspecialchars($o['customer_name']) ?></td>
            <td class="p-3 border-b border-border"><?= htmlspecialchars($o['customer_email']) ?></td>
            <td class="p-3 border-b border-border"><?= htmlspecialchars($o['customer_phone']) ?></td>
            <td class="p-3 border-b border-border"><?= number_format((float)$o['total'], 2, ',', ' ') ?> €</td>
            <td class="p-3 border-b border-border text-foreground/70"><?= htmlspecialchars($o['status']) ?></td>
            <td class="p-3 border-b border-border text-foreground/60"><?= htmlspecialchars($o['created_at']) ?></td>
            <td class="p-3 border-b border-border">
              <button class="px-2 py-1 border border-border rounded-sm text-sm" data-open="<?= (int)$o['id'] ?>">Voir</button>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<div id="order-modal" class="fixed inset-0 z-[60] hidden items-center justify-center">
  <div class="absolute inset-0 bg-black/40" data-close></div>
  <div class="relative z-10 w-[94%] max-w-2xl rounded-sm border border-border bg-background p-4 shadow-soft">
    <div class="flex items-center justify-between mb-3">
      <h3 class="font-display text-lg">Détails de commande</h3>
      <button class="p-2" data-close aria-label="Fermer">✕</button>
    </div>
    <div id="order-body" class="text-sm text-foreground/80">Chargement...</div>
  </div>
</div>

<script>
(function(){
  var modal=document.getElementById('order-modal');
  var body=document.getElementById('order-body');
  document.querySelectorAll('[data-open]').forEach(function(btn){
    btn.addEventListener('click', function(){
      var id=this.getAttribute('data-open');
      fetch('/admin-order-details?id='+encodeURIComponent(id))
        .then(r=>r.text()).then(html=>{ body.innerHTML=html; modal.classList.remove('hidden'); modal.classList.add('flex'); });
    });
  });
  modal.addEventListener('click', function(e){ if(e.target.hasAttribute('data-close')||e.target.getAttribute('aria-label')==='Fermer') { modal.classList.add('hidden'); modal.classList.remove('flex'); }});
})();
</script>
<?php require_once 'includes/footer.php'; ?>
