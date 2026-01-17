<?php
session_start();
/**
 * ANARA - Routeur principal
 * Gère le routing pour toutes les pages du site
 */

// Fonction pour charger une vue avec layout
function loadView($view, $data = []) {
    // Extraire les données pour les utiliser dans la vue
    extract($data);
    
    // Démarrer la capture de sortie
    ob_start();
    
    // Inclure la vue
    include "views/{$view}.php";
    
    // Récupérer le contenu
    $content = ob_get_clean();
    
    // Inclure le layout principal
    include 'views/layout.php';
}

// Charger la configuration
$config = file_exists(__DIR__ . '/config.php') ? include __DIR__ . '/config.php' : ['admin_path' => '/tower-mediaforester'];
$ADMIN_PATH = $config['admin_path'] ?? '/tower-mediaforester';

// Configuration des routes
$routes = [
    '/' => ['view' => 'home', 'title' => 'ANARA | Mode Féminine Africaine & Moderne'],
    '/home' => ['view' => 'home', 'title' => 'ANARA | Mode Féminine Africaine & Moderne'],
    '/abayas' => ['view' => 'abayas', 'title' => 'Abayas | ANARA - Mode Féminine Africaine'],
    '/ensembles' => ['view' => 'ensembles', 'title' => 'Ensembles | ANARA - Mode Féminine Africaine'],
    '/robes-pagne' => ['view' => 'robes-pagne', 'title' => 'Robes Pagne | ANARA - Mode Féminine Africaine'],
    '/nouveautes' => ['view' => 'nouveautes', 'title' => 'Nouveautés | ANARA - Mode Féminine Africaine'],
    '/contact' => ['view' => 'contact', 'title' => 'Contact | ANARA - Mode Féminine Africaine'],
    '/cart' => ['view' => 'cart', 'title' => 'Votre Panier | ANARA - Mode Féminine Africaine'],
    '/detail-produit' => ['view' => 'detail-produit', 'title' => 'Ensemble Soirée Dorée | ANARA - Mode Féminine Africaine'],
    '/checkout' => ['view' => 'checkout', 'title' => 'Valider la commande | ANARA'],
    '/payment' => ['view' => 'payment', 'title' => 'Paiement | ANARA'],
    $ADMIN_PATH => ['view' => 'admin', 'title' => 'ANARA — Administration', 'is_admin' => true],
    $ADMIN_PATH . '/categories' => ['view' => 'admin-categories', 'title' => 'Catégories — Admin | ANARA', 'is_admin' => true],
    $ADMIN_PATH . '/produits' => ['view' => 'admin-products', 'title' => 'Produits — Admin | ANARA', 'is_admin' => true],
    $ADMIN_PATH . '/produits/ajouter' => ['view' => 'admin-products-create', 'title' => 'Ajouter un produit — Admin | ANARA', 'is_admin' => true],
    $ADMIN_PATH . '/produits-phares' => ['view' => 'admin-products-featured', 'title' => 'Produits phares — Admin | ANARA', 'is_admin' => true],
    $ADMIN_PATH . '/produits/modifier' => ['view' => 'admin-products-edit', 'title' => 'Modifier un produit — Admin | ANARA', 'is_admin' => true],
    $ADMIN_PATH . '/commandes' => ['view' => 'admin-orders', 'title' => 'Commandes — Admin | ANARA', 'is_admin' => true],
    $ADMIN_PATH . '/navigation' => ['view' => 'admin-navigation', 'title' => 'Navigation — Admin | ANARA', 'is_admin' => true],
    $ADMIN_PATH . '/tags' => ['view' => 'admin-tags', 'title' => 'Tags — Admin | ANARA', 'is_admin' => true],
    $ADMIN_PATH . '/parametres' => ['view' => 'admin-settings', 'title' => 'Paramètres — Admin | ANARA', 'is_admin' => true],
    $ADMIN_PATH . '/produits/images' => ['view' => 'admin-products-images', 'title' => 'Images produit — Admin | ANARA', 'is_admin' => true],
    $ADMIN_PATH . '/tailles' => ['view' => 'admin-sizes', 'title' => 'Tailles — Admin | ANARA', 'is_admin' => true],
   $ADMIN_PATH . '/produits/apercu' => ['view' => 'admin-product-preview', 'title' => 'Aperçu produit — Admin | ANARA', 'is_admin' => true],
];

// Récupérer l'URI demandée
$request_uri = $_SERVER['REQUEST_URI'];
$path = parse_url($request_uri, PHP_URL_PATH);

// Supprimer le slash final si présent (sauf pour la racine)
if ($path !== '/' && substr($path, -1) === '/') {
    $path = rtrim($path, '/');
}

// Servir le favicon depuis les assets
if ($path === '/favicon.ico') {
    $favicon = 'assets/images/favicon_dd15dcde9da684402cd56070688bc4d18d2ebb46.ico';
    if (file_exists($favicon)) {
        header('Content-Type: image/x-icon');
        header('Cache-Control: public, max-age=604800');
        readfile($favicon);
        exit;
    }
}

// Gestion ajout panier
if ($path === '/add-to-cart' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['product_id'] ?? null;
    $name = $_POST['product_name'] ?? 'Produit';
    $price = floatval($_POST['price'] ?? 0);
    $qty = intval($_POST['qty'] ?? 1);
    $size_id = isset($_POST['size_id']) ? (int)$_POST['size_id'] : null;
    $return = $_POST['return_to'] ?? '/cart';
    // Guard: prevent adding made-to-order products and validate sizes
    if ($id && ctype_digit((string)$id)) {
        try {
            require_once __DIR__ . '/lib/sqlite.php';
            $pdo_chk = db();
            $st = $pdo_chk->prepare('SELECT slug, made_to_order, has_sizes FROM products WHERE id = ?');
            $st->execute([(int)$id]);
            if ($row = $st->fetch(PDO::FETCH_ASSOC)) {
                if ((int)($row['made_to_order'] ?? 0) === 1) {
                    $redir = '/detail-produit?slug=' . urlencode($row['slug']) . '&mto=1';
                    header('Location: ' . $redir);
                    exit;
                }
                if ((int)($row['has_sizes'] ?? 0) === 1) {
                    // require valid size and check stock
                    if (!$size_id) {
                        $redir = '/detail-produit?slug=' . urlencode($row['slug']) . '&err=nosize';
                        header('Location: ' . $redir);
                        exit;
                    }
                    $ps = $pdo_chk->prepare('SELECT stock FROM product_size_stock WHERE product_id = ? AND size_id = ?');
                    $ps->execute([(int)$id, (int)$size_id]);
                    $stk = (int)($ps->fetchColumn() ?: 0);
                    if ($stk <= 0) {
                        $redir = '/detail-produit?slug=' . urlencode($row['slug']) . '&err=outofstock';
                        header('Location: ' . $redir);
                        exit;
                    }
                }
            }
        } catch (Throwable $e) { /* ignore and proceed */ }
    }
    if (!$id) { $id = 'prod-'.uniqid(); }
    if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
    $key = $id . ($size_id ? ('#s'.$size_id) : '');
    if (!isset($_SESSION['cart'][$key])) {
        $_SESSION['cart'][$key] = ['id'=>$id,'name'=>$name,'price'=>$price,'qty'=>0];
        if ($size_id) { $_SESSION['cart'][$key]['size_id'] = $size_id; }
    }
    $_SESSION['cart'][$key]['qty'] += max(1, $qty);
    header('Location: ' . $return);
    exit;
}

// Mise à jour panier: modifier quantité
if ($path === '/update-cart' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['product_id'] ?? null;
    $qty = intval($_POST['qty'] ?? 1);
    if ($id && isset($_SESSION['cart'][$id])) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id]['qty'] = $qty;
        }
    }
    header('Location: ' . ($_POST['return_to'] ?? '/cart'));
    exit;
}

// Suppression panier: retirer un article
if ($path === '/remove-from-cart' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['product_id'] ?? null;
    // clear all if special flag
    if (($id === '__clear_all__') || isset($_POST['clear'])) {
        $_SESSION['cart'] = [];
    } else if ($id && isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    header('Location: ' . ($_POST['return_to'] ?? '/cart'));
    exit;
}

// Routes dynamiques: /collection/{slug}
if (preg_match('#^/collection/([a-z0-9-]+)$#i', $path, $m)) {
    $cat_slug = $m[1];
    require_once __DIR__ . '/lib/sqlite.php';
    $pdo_col = db();
    
    // Get category
    $cat_st = $pdo_col->prepare('SELECT id, name, slug FROM categories WHERE slug = ?');
    $cat_st->execute([$cat_slug]);
    $category = $cat_st->fetch(PDO::FETCH_ASSOC);
    
    // Get first product image for OG
    $og_img = '';
    if ($category) {
        $prod_img_st = $pdo_col->prepare('SELECT pi.image_url FROM products_images pi JOIN products p ON p.id = pi.product_id WHERE p.category_id = ? AND p.is_active = 1 ORDER BY p.id DESC, pi.sort_order ASC LIMIT 1');
        $prod_img_st->execute([(int)$category['id']]);
        $og_img = $prod_img_st->fetchColumn() ?: '';
    }
    
    $pageData = [
        'title' => ucfirst($cat_slug) . ' | ANARA - Mode Féminine Africaine',
        'current_page' => 'collection',
        'meta_description' => 'Découvrez notre collection de ' . ($category['name'] ?? $cat_slug) . '. Mode africaine moderne et élégante.',
        'canonical_url' => "https://anara.com/collection/{$cat_slug}",
        'og_title' => ucfirst($cat_slug) . ' | ANARA',
        'og_description' => 'Découvrez notre collection de ' . ($category['name'] ?? $cat_slug),
        'og_image' => $og_img ?: '',
        'og_url' => "https://anara.com/collection/{$cat_slug}",
        'og_type' => 'website',
        'twitter_card' => 'summary_large_image',
        'twitter_title' => ucfirst($cat_slug) . ' | ANARA',
        'twitter_description' => 'Découvrez notre collection de ' . ($category['name'] ?? $cat_slug),
        'twitter_image' => $og_img ?: '',
        'cat_slug' => $cat_slug
    ];
    loadView('collection', $pageData);
    exit;
}

// Route dynamique: /detail-produit avec slug et uid
if ($path === '/detail-produit' && !empty($_GET['slug'])) {
    require_once __DIR__ . '/lib/sqlite.php';
    $pdo_prod = db();
    $slug = trim($_GET['slug']);
    $uid = isset($_GET['uid']) ? trim($_GET['uid']) : '';
    
    $st = $pdo_prod->prepare('SELECT p.id, p.name, p.slug, p.price, p.description, p.sizes, p.stock, p.is_active, p.made_to_order FROM products p WHERE p.slug = ?');
    $st->execute([$slug]);
    $prod = $st->fetch(PDO::FETCH_ASSOC);
    
    if ($prod) {
        // Get product image for OG
        $img_st = $pdo_prod->prepare('SELECT image_url FROM products_images WHERE product_id = ? ORDER BY sort_order ASC LIMIT 1');
        $img_st->execute([(int)$prod['id']]);
        $prod_image = $img_st->fetchColumn() ?: '';
        
        // Truncate description to 160 chars for meta
        $meta_desc = substr(strip_tags($prod['description']), 0, 160);
        if (strlen($prod['description']) > 160) $meta_desc .= '...';
        
        $pageData = [
            'title' => htmlspecialchars($prod['name']) . ' | ANARA',
            'current_page' => 'detail-produit',
            'meta_description' => $meta_desc ?: 'Découvrez ' . $prod['name'] . ' sur ANARA',
            'meta_keywords' => 'mode africaine, ' . strtolower($prod['name']),
            'canonical_url' => 'https://anara.com/detail-produit?slug=' . urlencode($prod['slug']) . '&uid=' . urlencode((string)$prod['id']),
            'og_title' => htmlspecialchars($prod['name']) . ' | ANARA',
            'og_description' => $meta_desc ?: 'Découvrez ' . $prod['name'],
            'og_image' => !empty($prod_image) ? $prod_image : '',
            'og_url' => 'https://anara.com/detail-produit?slug=' . urlencode($prod['slug']) . '&uid=' . urlencode((string)$prod['id']),
            'og_type' => 'product',
            'twitter_card' => 'summary_large_image',
            'twitter_title' => htmlspecialchars($prod['name']),
            'twitter_description' => $meta_desc,
            'twitter_image' => !empty($prod_image) ? $prod_image : ''
        ];
        loadView('detail-produit', $pageData);
        exit;
    }
}

// Vérifier si la route existe
if (array_key_exists($path, $routes)) {
    $route = $routes[$path];
    
    // Get default logo for OG fallback
    $default_og_image = '';
    try {
        require_once __DIR__ . '/lib/sqlite.php';
        $pdo_logo = db();
        $logo_st = $pdo_logo->prepare('SELECT value FROM settings WHERE key = ?');
        $logo_st->execute(['site_logo']);
        $default_og_image = $logo_st->fetchColumn() ?: '';
    } catch (Throwable $e) {}
    
    // Définir les données de la page
    $pageData = [
        'title' => $route['title'],
        'current_page' => basename($path) ?: 'main',
        'meta_description' => getMetaDescription($path),
        'canonical_url' => "https://anara.com" . $path,
        'og_image' => $default_og_image,
        'twitter_image' => $default_og_image,
        'is_admin' => !empty($route['is_admin'])
    ];
    
    // Si route admin: inclure header admin + vue + footer global (site)
    if (!empty($route['is_admin'])) {
        $is_admin = true;
        $title = $pageData['title'] ?? 'Admin';
        $is_admin = true;
        // Start output buffering so views can safely call header('Location: ...')
        ob_start();
        require 'includes/admin-header.php';
        include "views/{$route['view']}.php";
        require 'includes/footer.php';
        ob_end_flush();
        exit;
    }

    // Sinon, utiliser le layout standard
    loadView($route['view'], $pageData);
    
} else {
    // Page 404
    http_response_code(404);
    $pageData = [
        'title' => '404 - Page non trouvée | ANARA',
        'current_page' => '404'
    ];
    loadView('404', $pageData);
}

// Fonction pour obtenir la meta description selon la page
function getMetaDescription($path) {
    $descriptions = [
        '/' => 'Découvrez ANARA, votre destination pour la mode féminine africaine contemporaine. Abayas élégantes, robes en pagne wax et ensembles coordonnés.',
        '/abayas' => 'Découvrez nos abayas élégantes. Modestie et raffinement pour chaque occasion.',
        '/ensembles' => 'Découvrez nos ensembles coordonnés en wax, bogolan et bazin. Harmonies parfaites pour un style affirmé.',
        '/robes-pagne' => 'L\'art du wax sublimé en robes féminines. Découvrez nos robes en pagne africain.',
        '/nouveautes' => 'Découvrez les dernières créations ANARA. Mode africaine moderne et tendance.',
        '/contact' => 'Contactez-nous pour toute question ou demande personnalisée. ANARA est à votre écoute.'
    ];
    
    return $descriptions[$path] ?? 'ANARA - Mode féminine africaine moderne et élégante.';
}
?>