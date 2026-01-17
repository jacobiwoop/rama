<!DOCTYPE html>
<html lang="fr">
  <?php $cfg = file_exists(__DIR__.'/../config.php') ? include __DIR__.'/../config.php' : []; $ADMIN_PATH = $cfg['admin_path'] ?? '/tower-mediaforester'; ?>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ANARA — Admin</title>
    <link rel="stylesheet" href="/assets/css/base.css">
    <link rel="stylesheet" href="/assets/css/layout.css">
    <link rel="stylesheet" href="/assets/css/components.css">
    <link rel="stylesheet" href="/assets/css/header.css">
                <link rel="stylesheet" href="/assets/styles.css">
    <script src="https://cdn.tailwindcss.com"></script>
   <style>
     /* Admin theme: gold/earth */
     .admin-gradient { background: linear-gradient(120deg, #e2c044 0%, #c9a641 35%, #a07a31 65%, #7a5c2d 100%); }
     .kpi-card { background: linear-gradient(135deg, rgba(226,192,68,0.18), rgba(122,92,45,0.12)); border: 1px solid rgba(122,92,45,0.25); box-shadow: 0 6px 20px rgba(122,92,45,0.18); }
     .kpi-icon { width: 36px; height: 36px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; background: rgba(226,192,68,0.25); color: #3b2f17; }
     .card-soft { background: rgba(255,255,255,0.6); border: 1px solid rgba(0,0,0,0.06); box-shadow: 0 6px 20px rgba(0,0,0,0.08); }
     .badge { display:inline-block; padding:2px 8px; border-radius:999px; font-size:11px; line-height:1; border:1px solid transparent; }
     .badge-green { background:#d1fae5; color:#065f46; border-color:#10b98133; }
     .badge-gray  { background:#e5e7eb; color:#111827; border-color:#11182722; }
     .badge-gold  { background:#f1e1a6; color:#3b2f17; border-color:#a07a3122; }
     .badge-blue  { background:#dbeafe; color:#1e3a8a; border-color:#1e3a8a22; }
     .btn-quick { border:1px solid #a07a31; color:#3b2f17; }
     .btn-quick:hover { background:#f6edd0; }
     .list-soft > div { transition: background .2s ease; }
     .list-soft > div:hover { background: rgba(226,192,68,0.08); }
   </style>

  </head>
  <body>
    <div class="min-h-screen bg-background">
      <header class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 bg-background/95 backdrop-blur-md shadow-soft">
        <div class="container mx-auto px-4">
          <div class="flex items-center justify-between h-20">
            <a class="flex items-center" href="/tower-mediaforester" >
              <h1 class="font-display text-2xl md:text-3xl font-semibold tracking-wide text-foreground">
                <span class="text-gold">A</span>NARA <span class="ml-2 text-sm font-body uppercase tracking-wider text-foreground/60">Admin</span>
              </h1>
            </a>
            <?php $current_path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: ''; ?>
            <nav id="main-nav" class="hidden lg:flex items-center space-x-6">
              <a class="elegant-underline font-body text-sm tracking-wider uppercase <?= ($current_path === '/') ? 'text-gold' : 'text-foreground/80 hover:text-foreground' ?> transition-colors duration-300" href="/tower-mediaforester">Dashboard</a>
              <a class="relative elegant-underline font-body text-sm tracking-wider uppercase <?= (strpos($current_path, $ADMIN_PATH.'/categories')===0) ? 'text-gold' : 'text-foreground/80 hover:text-foreground' ?> transition-colors duration-300" href="<?= htmlspecialchars($ADMIN_PATH) ?>/categories">
                Catégories
                <?php if (strpos($current_path, $ADMIN_PATH.'/categories')===0): ?>
                  <span class="ml-2 inline-block align-middle text-[10px] px-1.5 py-0.5 rounded bg-gold text-earth">Actif</span>
                <?php endif; ?>
              </a>
              <a class="relative elegant-underline font-body text-sm tracking-wider uppercase <?= (strpos($current_path, $ADMIN_PATH.'/produits')===0) ? 'text-gold' : 'text-foreground/80 hover:text-foreground' ?> transition-colors duration-300" href="<?= htmlspecialchars($ADMIN_PATH) ?>/produits">Produits</a>
              <a class="elegant-underline font-body text-sm tracking-wider uppercase <?= (strpos($current_path, $ADMIN_PATH.'/commandes')===0) ? 'text-gold' : 'text-foreground/80 hover:text-foreground' ?> transition-colors duration-300" href="<?= htmlspecialchars($ADMIN_PATH) ?>/commandes">Commandes</a>
              <a class="elegant-underline font-body text-sm tracking-wider uppercase <?= (strpos($current_path, $ADMIN_PATH.'/navigation')===0) ? 'text-gold' : 'text-foreground/80 hover:text-foreground' ?> transition-colors duration-300" href="<?= htmlspecialchars($ADMIN_PATH) ?>/navigation">Navigation</a>
              <a class="elegant-underline font-body text-sm tracking-wider uppercase <?= (strpos($current_path, $ADMIN_PATH.'/tags')===0) ? 'text-gold' : 'text-foreground/80 hover:text-foreground' ?> transition-colors duration-300" href="<?= htmlspecialchars($ADMIN_PATH) ?>/tags">Tags</a>
              <a class="elegant-underline font-body text-sm tracking-wider uppercase <?= (strpos($current_path, $ADMIN_PATH.'/tailles')===0) ? 'text-gold' : 'text-foreground/80 hover:text-foreground' ?> transition-colors duration-300" href="<?= htmlspecialchars($ADMIN_PATH) ?>/tailles">Tailles</a>
              <a class="elegant-underline font-body text-sm tracking-wider uppercase <?= (strpos($current_path, $ADMIN_PATH.'/parametres')===0) ? 'text-gold' : 'text-foreground/80 hover:text-foreground' ?> transition-colors duration-300" href="<?= htmlspecialchars($ADMIN_PATH) ?>/parametres">Paramètres</a>
            </nav>
            <div class="flex items-center space-x-3">
              <span class="hidden sm:inline text-xs font-body px-2 py-1 rounded bg-card text-card-foreground border border-border">Connecté</span>
              <button id="hamburger-btn" class="lg:hidden p-2 text-foreground/80 hover:text-foreground transition-colors" aria-label="Menu">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-menu w-6 h-6">
                  <line x1="4" x2="20" y1="12" y2="12"></line>
                  <line x1="4" x2="20" y1="6" y2="6"></line>
                  <line x1="4" x2="20" y1="18" y2="18"></line>
                </svg>
              </button>
            </div>
          </div>
        </div>
      </header>
      <div style="height:84px"></div>
