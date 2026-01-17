<!DOCTYPE html>
<html lang="fr">
    <head>
        <!-- Head: metadata, SEO and stylesheets -->
        <meta charset=utf-8>
        <meta name=viewport content="width=device-width, initial-scale=1.0">
        <title><?= htmlspecialchars($title ?? 'ANARA | Mode Féminine Africaine &amp; Moderne - Abayas, Robes Pagne, Ensembles Wax') ?></title>
        <meta name=description content="<?= htmlspecialchars($meta_description ?? 'Découvrez ANARA, votre destination pour la mode féminine africaine contemporaine. Abayas élégantes, robes en pagne wax et ensembles coordonnés. Livraison France et international.') ?>">
        <meta name=author content=ANARA>
        <meta name=keywords content="<?= htmlspecialchars($meta_keywords ?? 'mode africaine, abaya, robe pagne, wax, ensemble africain, mode femme, ankara, kente, bogolan') ?>">
        <meta property=og:title content="<?= htmlspecialchars($og_title ?? 'ANARA | Mode Féminine Africaine &amp; Moderne') ?>">
        <meta property=og:description content="<?= htmlspecialchars($og_description ?? 'Découvrez notre collection d\'abayas élégantes, robes en pagne wax et ensembles coordonnés qui célèbrent la beauté africaine.') ?>">
        <meta property=og:type content="<?= htmlspecialchars($og_type ?? 'website') ?>">
        <meta property=og:url content="<?= htmlspecialchars($og_url ?? '') ?>">
        <meta property=og:image content="<?= htmlspecialchars($og_image ?? '') ?>">
        <meta name=twitter:card content="<?= htmlspecialchars($twitter_card ?? 'summary_large_image') ?>">
        <meta name=twitter:title content="<?= htmlspecialchars($twitter_title ?? 'ANARA | Mode Féminine Africaine &amp; Moderne') ?>">
        <meta name=twitter:description content="<?= htmlspecialchars($twitter_description ?? 'Découvrez notre collection d\'abayas élégantes, robes en pagne wax et ensembles coordonnés.') ?>">
        <meta name=twitter:image content="<?= htmlspecialchars($twitter_image ?? '') ?>">
        <?php if (!empty($canonical_url)): ?>
          <link rel=canonical href="<?= htmlspecialchars($canonical_url) ?>">
        <?php endif; ?>
        <?php if (!empty($is_admin) && $is_admin): ?>
          <meta name=robots content="noindex, nofollow">
        <?php endif; ?>
        <link type=image/x-icon rel="shortcut icon" href=/assets/images/favicon_dd15dcde9da684402cd56070688bc4d18d2ebb46.ico>

        <link rel="stylesheet" href="/assets/css/base.css">
        <link rel="stylesheet" href="/assets/css/layout.css">
        <link rel="stylesheet" href="/assets/css/components.css">
        <link rel="preload" as="font" type="font/woff2" crossorigin href="/assets/fonts/font_74db058fe06da79b5dbf5b33d12041ddd45de510.woff2">
        <link rel="preload" as="font" type="font/woff2" crossorigin href="/assets/fonts/font_c57593e0adc4cf99dd9e67cb782242220a061a9d.woff2">
        <link rel="stylesheet" href="/assets/css/header.css">
        <link rel="stylesheet" href="/assets/css/ensembles.css">
        <link rel="stylesheet" href="/assets/css/detail-produit.css">

          
    </head>
        <!-- Main Content -->
            <link rel="stylesheet" href="/assets/styles.css">
    <body __processed_9414aa72-bfeb-4263-a31c-754db7120974__=true>

<div id=root bis_skin_checked=1>

<div role=region aria-label="Notifications (F8)" tabindex=-1 style=pointer-events:none bis_skin_checked=1>
                <ol tabindex=-1 class="fixed top-0 z-[100] flex max-h-screen w-full flex-col-reverse p-4 sm:bottom-0 sm:right-0 sm:top-auto sm:flex-col md:max-w-[420px]">
                </ol>
            </div>
            

<!-- Section: Section — ANARA -->
<section aria-label="Notifications alt+T" tabindex=-1 aria-live=polite aria-relevant="additions text" aria-atomic=false>

            </section>

<div class="min-h-screen bg-background" bis_skin_checked=1>
                

<!-- Section: Header -->
<header class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 bg-background/95 backdrop-blur-md shadow-soft">

<div class="container mx-auto px-4" bis_skin_checked=1>

<div class="flex items-center justify-between h-20" bis_skin_checked=1>
                            <a class="flex items-center" href=/>
                            <h1 class="font-display text-2xl md:text-3xl font-semibold tracking-wide text-foreground">
                                <span class=text-gold>A</span>NARA</h1>
                            </a>
                            <?php
require_once __DIR__ . '/../lib/sqlite.php';
$pdo_nav = db();
$show_new = (int)($pdo_nav->query("SELECT value FROM settings WHERE key='nav_show_new'")->fetchColumn() ?: 1);
$sel = $pdo_nav->query("SELECT c.name, c.slug, nc.label FROM navbar_categories nc JOIN categories c ON c.id = nc.category_id WHERE nc.active = 1 ORDER BY c.name ASC")->fetchAll(PDO::FETCH_ASSOC);
$maxVisible = 3; $visible = array_slice($sel,0,$maxVisible); $more=array_slice($sel,$maxVisible);
?>
<nav id="main-nav" class="hidden lg:flex items-center space-x-8">
                                <a class="elegant-underline font-body text-sm tracking-wider uppercase text-foreground/80 hover:text-foreground transition-colors duration-300" href=/>Accueil</a>
                                <?php foreach ($visible as $it): $label = ($it['label']!==''?$it['label']:$it['name']); ?>
                                <a class="elegant-underline font-body text-sm tracking-wider uppercase text-foreground/80 hover:text-foreground transition-colors duration-300" href="/collection/<?= htmlspecialchars($it['slug']) ?>"><?= htmlspecialchars($label) ?></a>
                                <?php endforeach; ?>
                                <?php if ($more): ?>
                                <div class="relative group">
                                  <button class="elegant-underline font-body text-sm tracking-wider uppercase text-foreground/80 hover:text-foreground transition-colors duration-300">Plus ▾</button>
                                  <div class="absolute left-0 mt-2 bg-background border border-border rounded-sm shadow-md hidden group-hover:block min-w-[180px] z-50">
                                    <?php foreach ($more as $it): $label = ($it['label']!==''?$it['label']:$it['name']); ?>
                                      <a class="block px-3 py-2 text-sm text-foreground/80 hover:text-foreground" href="/collection/<?= htmlspecialchars($it['slug']) ?>"><?= htmlspecialchars($label) ?></a>
                                    <?php endforeach; ?>
                                  </div>
                                </div>
                                <?php endif; ?>
                                <?php if ($show_new): ?>
                                <a class="elegant-underline font-body text-sm tracking-wider uppercase text-foreground/80 hover:text-foreground transition-colors duration-300" href=/nouveautes>Nouveautés</a>
                                <?php endif; ?>
                                <a class="elegant-underline font-body text-sm tracking-wider uppercase text-foreground/80 hover:text-foreground transition-colors duration-300" href=/contact>Contact</a>
                            </nav>

<div class="flex items-center space-x-4" bis_skin_checked=1>
               <?php
                 // Dynamic social links from settings
                 try {
                   require_once __DIR__ . '/../lib/sqlite.php';
                   $pdo_soc = db();
                   $ig = $pdo_soc->query("SELECT value FROM settings WHERE key='instagram_url'")->fetchColumn();
                   $fb = $pdo_soc->query("SELECT value FROM settings WHERE key='facebook_url'")->fetchColumn();
                   $tt = $pdo_soc->query("SELECT value FROM settings WHERE key='tiktok_url'")->fetchColumn();
                   $li = $pdo_soc->query("SELECT value FROM settings WHERE key='linkedin_url'")->fetchColumn();
                   $wa = $pdo_soc->query("SELECT value FROM settings WHERE key='whatsapp_number'")->fetchColumn();
                   $wa_link = null;
                   if ($wa) { $wa_link = 'https://wa.me/' . preg_replace('/\D+/', '', (string)$wa); }
                 } catch (Throwable $e) { $ig=$fb=$tt=$li=null; $wa_link=null; }
               ?>
               <div class="hidden md:flex items-center gap-2">
                 <?php if ($wa_link): ?>
                   <a href="<?= htmlspecialchars($wa_link) ?>" target="_blank" rel="nofollow noopener" aria-label="WhatsApp" class="p-2 text-foreground/60 hover:text-gold transition-colors">
                     <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone w-5 h-5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                   </a>
                 <?php endif; ?>
                 <?php if ($ig): ?>
                   <a href="<?= htmlspecialchars($ig) ?>" target="_blank" aria-label="Instagram" class="p-2 text-foreground/60 hover:text-gold transition-colors">
                     <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-instagram w-5 h-5"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg>
                   </a>
                 <?php endif; ?>
                 <?php if ($fb): ?>
                   <a href="<?= htmlspecialchars($fb) ?>" target="_blank" aria-label="Facebook" class="p-2 text-foreground/60 hover:text-gold transition-colors">
                     <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-facebook w-5 h-5"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                   </a>
                 <?php endif; ?>
                 <?php if ($tt): ?>
                   <a href="<?= htmlspecialchars($tt) ?>" target="_blank" aria-label="TikTok" class="p-2 text-foreground/60 hover:text-gold transition-colors">
                     <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-music w-5 h-5"><path d="M9 18V5l12-2v13"></path><path d="M9 9l12-2"></path><circle cx="6" cy="18" r="3"></circle><circle cx="18" cy="16" r="3"></circle></svg>
                   </a>
                 <?php endif; ?>
                 <?php if ($li): ?>
                   <a href="<?= htmlspecialchars($li) ?>" target="_blank" aria-label="LinkedIn" class="p-2 text-foreground/60 hover:text-gold transition-colors">
                     <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-linkedin w-5 h-5"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
                   </a>
                 <?php endif; ?>
               </div>
                                <button class="p-2 text-foreground/80 hover:text-foreground transition-colors" aria-label=Rechercher>
                                    <svg xmlns=http://www.w3.org/2000/svg width=24 height=24 viewBox="0 0 24 24" fill=none stroke=currentColor stroke-width=2 stroke-linecap=round stroke-linejoin=round class="lucide lucide-search w-5 h-5">
                                        <circle cx=11 cy=11 r=8>
                                        </circle>
                                        <path d="m21 21-4.3-4.3">
                                    </path>
                                </svg>
                            </button>
                            <?php $cart_count = 0; if (!empty($_SESSION['cart'])) { foreach ($_SESSION['cart'] as $it) { $cart_count += (int)$it['qty']; } } ?>
                            <a href="/cart" class="p-2 text-foreground/80 hover:text-foreground transition-colors relative">
                                <svg xmlns=http://www.w3.org/2000/svg width=24 height=24 viewBox="0 0 24 24" fill=none stroke=currentColor stroke-width=2 stroke-linecap=round stroke-linejoin=round class="lucide lucide-shopping-bag w-5 h-5">
                                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z">
                                </path>
                                <path d="M3 6h18">
                            </path>
                            <path d="M16 10a4 4 0 0 1-8 0">
                        </path>
                    </svg>
                    <?php if ($cart_count > 0): ?>
                    <span class="absolute -top-1 -right-1 w-4 h-4 bg-gold text-earth text-xs flex items-center justify-center rounded-full font-semibold"><?= $cart_count ?></span>
                    <?php endif; ?>
                </a>
                <button class="hidden sm:block p-2 text-foreground/80 hover:text-foreground transition-colors">
                    <svg xmlns=http://www.w3.org/2000/svg width=24 height=24 viewBox="0 0 24 24" fill=none stroke=currentColor stroke-width=2 stroke-linecap=round stroke-linejoin=round class="lucide lucide-user w-5 h-5">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2">
                    </path>
                    <circle cx=12 cy=7 r=4>
                    </circle>
                </svg>
            </button>
            <button id="hamburger-btn" class="lg:hidden p-2 text-foreground/80 hover:text-foreground transition-colors" aria-label="Menu">
                <svg xmlns=http://www.w3.org/2000/svg width=24 height=24 viewBox="0 0 24 24" fill=none stroke=currentColor stroke-width=2 stroke-linecap=round stroke-linejoin=round class="lucide lucide-menu w-6 h-6">
                    <line x1=4 x2=20 y1=12 y2=12>
                    </line>
                    <line x1=4 x2=20 y1=6 y2=6>
                    </line>
                    <line x1=4 x2=20 y1=18 y2=18>
                    </line>
                </svg>
            </button>
        </div>
    </div>
</div>
</header>
