<?php require_once 'includes/admin-header.php'; ?>
<?php require_once __DIR__ . '/../lib/sqlite.php'; $pdo = db(); ?>
<?php
// KPIs
$k_total_products = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$k_active_products = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE is_active=1")->fetchColumn();
$k_mto_products = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE COALESCE(made_to_order,0)=1")->fetchColumn();
$k_categories = (int)$pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$k_tags = (int)$pdo->query("SELECT COUNT(*) FROM tags")->fetchColumn();
$k_sizes = (int)$pdo->query("SELECT COUNT(*) FROM sizes WHERE active=1")->fetchColumn();
$k_nav_active = (int)$pdo->query("SELECT COUNT(*) FROM navbar_categories WHERE active=1")->fetchColumn();

$low = (int)($pdo->query("SELECT value FROM settings WHERE key='low_stock_threshold'")->fetchColumn() ?: 3);
$k_no_stock_global = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE COALESCE(has_sizes,0)=0 AND COALESCE(stock,0)<=0")->fetchColumn();
$k_low_stock_global = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE COALESCE(has_sizes,0)=0 AND COALESCE(stock,0) <= $low")->fetchColumn();
$k_zero_size_variants = (int)$pdo->query("SELECT COUNT(DISTINCT product_id) FROM product_size_stock WHERE stock<=0")->fetchColumn();
$k_low_size_variants = (int)$pdo->query("SELECT COUNT(DISTINCT product_id) FROM product_size_stock WHERE stock <= $low")->fetchColumn();

// Social settings
$whats = $pdo->query("SELECT value FROM settings WHERE key='whatsapp_number'")->fetchColumn();
$ig = $pdo->query("SELECT value FROM settings WHERE key='instagram_url'")->fetchColumn();
$fb = $pdo->query("SELECT value FROM settings WHERE key='facebook_url'")->fetchColumn();
$tt = $pdo->query("SELECT value FROM settings WHERE key='tiktok_url'")->fetchColumn();
$li = $pdo->query("SELECT value FROM settings WHERE key='linkedin_url'")->fetchColumn();
?>
<section class="pt-24 pb-10">
  <div class="container mx-auto px-4">
    <div class="bg-card border border-border rounded-sm p-6 shadow-soft">
      <h2 class="font-display text-2xl text-foreground mb-4">Tableau de bord</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="p-4 kpi-card rounded-sm">
          <div class="flex items-center gap-3 mb-1">
            <span class="kpi-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-box"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16"/><path d="m3.29 7 8.71 5 8.7-5"/><path d="M12 22V12"/></svg>
            </span>
            <div class="text-xs uppercase text-foreground/60">Produits</div>
          </div>
          <div class="text-2xl font-semibold"><?= $k_total_products ?></div>
          <div class="mt-1 text-sm">
            <span class="badge badge-green">Actifs: <?= $k_active_products ?></span>
            <span class="badge badge-gold ml-2">Sur commande: <?= $k_mto_products ?></span>
          </div>
        </div>
        <div class="p-4 kpi-card rounded-sm">
          <div class="flex items-center gap-3 mb-1">
            <span class="kpi-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layers"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
            </span>
            <div class="text-xs uppercase text-foreground/60">Catalogue</div>
          </div>
          <div class="text-2xl font-semibold"><?= $k_categories ?></div>
          <div class="mt-1 text-sm">
            <span class="badge badge-blue">Tags: <?= $k_tags ?></span>
            <span class="badge badge-gray ml-2">Tailles: <?= $k_sizes ?></span>
          </div>
        </div>
        <div class="p-4 kpi-card rounded-sm">
          <div class="flex items-center gap-3 mb-1">
            <span class="kpi-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-navigation"><polygon points="3 11 22 2 13 21 11 13 3 11"/></svg>
            </span>
            <div class="text-xs uppercase text-foreground/60">Navigation</div>
          </div>
          <div class="text-2xl font-semibold"><?= $k_nav_active ?></div>
          <div class="mt-1 text-sm text-foreground/60">Catégories dans la navbar</div>
        </div>
        <div class="p-4 kpi-card rounded-sm">
          <div class="flex items-center gap-3 mb-1">
            <span class="kpi-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-share-2"><circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"></line><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"></line></svg>
            </span>
            <div class="text-xs uppercase text-foreground/60">Paramètres sociaux</div>
          </div>
          <div class="text-2xl font-semibold"><?= ($whats?1:0)+($ig?1:0)+($fb?1:0)+($tt?1:0)+($li?1:0) ?>/5</div>
          <div class="mt-1 text-sm text-foreground/60">WhatsApp, IG, FB, TikTok, LinkedIn</div>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="p-4 card-soft rounded-sm">
          <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold flex items-center gap-2"><span class="kpi-icon" style="width:28px;height:28px"><svg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='lucide lucide-alert-triangle'><path d='M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z'/><path d='M12 9v4'/><path d='M12 17h.01'/></svg></span>Stocks faibles</h3>
            <div class="text-xs text-foreground/60">Seuil: <?= $low ?></div>
          </div>
          <div class="text-sm text-foreground/80">
            <div>Produits (sans tailles) à 0: <?= $k_no_stock_global ?> — ≤ seuil: <?= $k_low_stock_global ?></div>
            <div>Produits (avec tailles) variants à 0: <?= $k_zero_size_variants ?> — variants ≤ seuil: <?= $k_low_size_variants ?></div>
          </div>
          <?php
            // Liste détaillée des faibles stocks (top 10)
            $low_products = $pdo->query("SELECT id, name, stock FROM products WHERE COALESCE(has_sizes,0)=0 AND COALESCE(stock,0) <= $low ORDER BY stock ASC, id ASC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
            $low_variants = $pdo->query("SELECT p.id, p.name, s.name AS size_name, ps.stock
              FROM product_size_stock ps JOIN products p ON p.id = ps.product_id JOIN sizes s ON s.id = ps.size_id
              WHERE ps.stock <= $low ORDER BY ps.stock ASC, p.id ASC, s.sort_order ASC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
          ?>
          <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
              <div class="text-xs uppercase text-foreground/60 mb-1">Produits (global)</div>
              <?php if ($low_products): foreach ($low_products as $lp): ?>
                <div class="flex items-center justify-between py-1 border-b border-border/50">
                  <span><?= htmlspecialchars($lp['name']) ?></span>
                  <span class="text-foreground/60">Stock: <?= (int)$lp['stock'] ?></span>
                </div>
              <?php endforeach; else: ?>
                <div class="text-foreground/60 text-sm">Rien à signaler</div>
              <?php endif; ?>
            </div>
            <div>
              <div class="text-xs uppercase text-foreground/60 mb-1">Tailles (variants)</div>
              <?php if ($low_variants): foreach ($low_variants as $lv): ?>
                <div class="flex items-center justify-between py-1 border-b border-border/50">
                  <span><?= htmlspecialchars($lv['name']) ?> — <em><?= htmlspecialchars($lv['size_name']) ?></em></span>
                  <span class="text-foreground/60">Stock: <?= (int)$lv['stock'] ?></span>
                </div>
              <?php endforeach; else: ?>
                <div class="text-foreground/60 text-sm">Rien à signaler</div>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <div class="p-4 card-soft rounded-sm">
          <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold flex items-center gap-2"><span class="kpi-icon" style="width:28px;height:28px"><svg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='lucide lucide-clock'><circle cx='12' cy='12' r='10'/><polyline points='12 6 12 12 16 14'/></svg></span>Derniers produits</h3>
            <a href="/tower-mediaforester/produits" class="text-sm underline">Voir tout</a>
          </div>
          <?php $last = $pdo->query("SELECT id, name, slug, is_active, made_to_order, has_sizes, stock FROM products ORDER BY id DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC); ?>
          <div>
            <?php if ($last): foreach ($last as $p): ?>
              <div class="flex items-center justify-between py-1 border-b border-border/50">
                <div>
                  <div class="font-medium">
                    <a href="/tower-mediaforester/produits/modifier?id=<?= (int)$p['id'] ?>" class="hover:text-gold"><?= htmlspecialchars($p['name']) ?></a>
                    <span class="text-xs text-foreground/60">(#<?= (int)$p['id'] ?>)</span>
                  </div>
                  <div class="text-xs text-foreground/60">
                    <?= ((int)$p['is_active'])? 'Actif' : 'Inactif' ?> · <?= ((int)$p['made_to_order'])? 'Sur commande' : 'Classique' ?> · <?= ((int)$p['has_sizes'])? 'Tailles' : 'Stock global' ?>
                  </div>
                </div>
                <div class="text-sm text-foreground/60">Stock: <?= (int)$p['stock'] ?></div>
              </div>
            <?php endforeach; else: ?>
              <div class="text-foreground/60 text-sm">Aucun produit</div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="p-4 border border-border bg-background/60 rounded-sm">
        <h3 class="font-semibold mb-3">Actions rapides</h3>
        <div class="flex flex-wrap gap-2 text-sm">
          <a class="px-3 py-2 border border-border rounded-sm hover:bg-background/80" href="/tower-mediaforester/produits/ajouter">Ajouter un produit</a>
          <a class="px-3 py-2 border border-border rounded-sm hover:bg-background/80" href="/tower-mediaforester/produits">Gérer les produits</a>
          <a class="px-3 py-2 border border-border rounded-sm hover:bg-background/80" href="/tower-mediaforester/categories">Gérer les catégories</a>
          <a class="px-3 py-2 border border-border rounded-sm hover:bg-background/80" href="/tower-mediaforester/tags">Gérer les tags</a>
          <a class="px-3 py-2 border border-border rounded-sm hover:bg-background/80" href="/tower-mediaforester/tailles">Gérer les tailles</a>
          <a class="px-3 py-2 border border-border rounded-sm hover:bg-background/80" href="/tower-mediaforester/navigation">Gérer la navigation</a>
          <a class="px-3 py-2 border border-border rounded-sm hover:bg-background/80" href="/tower-mediaforester/parametres">Paramètres (WhatsApp + Réseaux + Seuil)</a>
        </div>
      </div>
    </div>
  </div>
</section>
