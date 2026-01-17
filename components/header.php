<?php
// Déterminer la page active pour la navigation
$current_page = basename($_SERVER['PHP_SELF'], '.php');
$nav_items = [
    'main' => ['label' => 'Accueil', 'url' => '/'],
    'abayas' => ['label' => 'Abayas', 'url' => '/abayas'],
    'robes-pagne' => ['label' => 'Robes Pagne', 'url' => '/robes-pagne'],
    'ensembles' => ['label' => 'Ensembles', 'url' => '/ensembles'],
    'nouveautes' => ['label' => 'Nouveautés', 'url' => '/nouveautes'],
    'contact' => ['label' => 'Contact', 'url' => '/contact']
];
?>

<!-- Section: Header -->
<header class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 bg-background/95 backdrop-blur-md shadow-soft">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between h-20">
            <a class="flex items-center" href="/">
                <h1 class="font-display text-2xl md:text-3xl font-semibold tracking-wide text-foreground">
                    <span class="text-gold">A</span>NARA
                </h1>
            </a>
            <nav class="hidden lg:flex items-center space-x-8">
                <?php
                require_once __DIR__ . '/../lib/sqlite.php';
                $pdo_nav = db();
                $show_new = (int)($pdo_nav->query("SELECT value FROM settings WHERE key='nav_show_new'")->fetchColumn() ?: 1);
                $sel = $pdo_nav->query("SELECT c.name, c.slug, nc.label FROM navbar_categories nc JOIN categories c ON c.id = nc.category_id WHERE nc.active = 1 ORDER BY c.name ASC")->fetchAll(PDO::FETCH_ASSOC);
                $maxVisible = 3; $visible = array_slice($sel,0,$maxVisible); $more=array_slice($sel,$maxVisible);
                ?>
                    <?php 
                    $isActive = ($current_page === $page) || ($current_page === 'index' && $page === 'main');
                    $activeClass = $isActive ? 'text-gold' : 'text-foreground/80 hover:text-foreground';
                    ?>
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
                      <a class="elegant-underline font-body text-sm tracking-wider uppercase text-foreground/80 hover:text-foreground transition-colors duration-300" href="/nouveautes">Nouveautés</a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
            <div class="flex items-center space-x-4">
                <button class="p-2 text-foreground/80 hover:text-foreground transition-colors" aria-label="Rechercher">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search w-5 h-5">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.3-4.3"></path>
                    </svg>
                </button>
                <button class="p-2 text-foreground/80 hover:text-foreground transition-colors relative">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-bag w-5 h-5">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                        <path d="M3 6h18"></path>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                    <span class="absolute -top-1 -right-1 w-4 h-4 bg-gold text-earth text-xs flex items-center justify-center rounded-full font-semibold">2</span>
                </button>
                <button class="hidden sm:block p-2 text-foreground/80 hover:text-foreground transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user w-5 h-5">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </button>
                <button class="lg:hidden p-2 text-foreground/80 hover:text-foreground transition-colors" aria-label="Menu">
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