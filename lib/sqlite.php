<?php
function get_db_path(): string {
    $config = file_exists(__DIR__ . '/../config.php') ? include __DIR__ . '/../config.php' : [];
    $db_path = $config['sqlite_path'] ?? (__DIR__ . '/../data/anara.sqlite');
    return $db_path;
}

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $path = get_db_path();
    $dir = dirname($path);
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    $dsn = 'sqlite:' . $path;
    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Init schema
    $pdo->exec("CREATE TABLE IF NOT EXISTS categories (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL UNIQUE,
        slug TEXT NOT NULL UNIQUE,
        description TEXT,
        image_url TEXT,
        sort_order INTEGER NOT NULL DEFAULT 0,
        created_at TEXT NOT NULL DEFAULT (datetime('now')),
        updated_at TEXT NOT NULL DEFAULT (datetime('now'))
    );");

    // Ensure columns exist for upgraded databases
    $cols = $pdo->query("PRAGMA table_info(categories)")->fetchAll(PDO::FETCH_ASSOC);
    $have = array_column($cols, 'name');
    if (!in_array('description', $have)) { $pdo->exec("ALTER TABLE categories ADD COLUMN description TEXT"); }
    if (!in_array('image_url', $have)) { $pdo->exec("ALTER TABLE categories ADD COLUMN image_url TEXT"); }
    if (!in_array('sort_order', $have)) { $pdo->exec("ALTER TABLE categories ADD COLUMN sort_order INTEGER NOT NULL DEFAULT 0"); }

    // Seed defaults if empty
    $count = (int)$pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    if ($count === 0) {
        $cfg = file_exists(__DIR__ . '/../config.php') ? include __DIR__ . '/../config.php' : [];
        $defaults = $cfg['default_categories'] ?? ['Abayas','Robes Pagne','Ensembles'];
        $ins = $pdo->prepare('INSERT INTO categories (name, slug, created_at, updated_at) VALUES (?, ?, datetime("now"), datetime("now"))');
        foreach ($defaults as $nm) {
            $sl = slugify($nm);
            try { $ins->execute([$nm, $sl]); } catch (Throwable $e) { /* ignore unique errors */ }
        }
    }

    // Products table
    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        slug TEXT NOT NULL UNIQUE,
        category_id INTEGER,
        price REAL NOT NULL DEFAULT 0,
        description TEXT,
        image_url TEXT,
        stock INTEGER NOT NULL DEFAULT 0,
        is_active INTEGER NOT NULL DEFAULT 1,
        sku TEXT,
        weight REAL,
        created_at TEXT NOT NULL DEFAULT (datetime('now')),
        updated_at TEXT NOT NULL DEFAULT (datetime('now')),
        FOREIGN KEY(category_id) REFERENCES categories(id)
    );
    ");
    // Ensure missing cols
    $pcols = $pdo->query("PRAGMA table_info(products)")->fetchAll(PDO::FETCH_ASSOC);
    $phave = array_column($pcols, 'name');
    if (!in_array('stock', $phave)) { $pdo->exec("ALTER TABLE products ADD COLUMN stock INTEGER NOT NULL DEFAULT 0"); }
    if (!in_array('is_active', $phave)) { $pdo->exec("ALTER TABLE products ADD COLUMN is_active INTEGER NOT NULL DEFAULT 1"); }

    // Ensure sizes column exists (legacy free-text sizes)
    $pcols = $pdo->query("PRAGMA table_info(products)")->fetchAll(PDO::FETCH_ASSOC);
    $phave = array_column($pcols, 'name');
    if (!in_array('sizes', $phave)) { $pdo->exec("ALTER TABLE products ADD COLUMN sizes TEXT"); }
    // Ensure made_to_order flag exists (0 = non, 1 = sur commande)
    if (!in_array('made_to_order', $phave)) { $pdo->exec("ALTER TABLE products ADD COLUMN made_to_order INTEGER NOT NULL DEFAULT 0"); }
    // Ensure has_sizes flag exists (0 = no variants, 1 = sizes variants)
    if (!in_array('has_sizes', $phave)) { $pdo->exec("ALTER TABLE products ADD COLUMN has_sizes INTEGER NOT NULL DEFAULT 0"); }

    // Drop deprecated columns sku, weight by table rebuild if present
    // Migrate any product.image_url to gallery before dropping column
    if (in_array('image_url', $phave)) {
        try {
            $sel = $pdo->query("SELECT id, image_url FROM products WHERE image_url IS NOT NULL AND image_url <> ''");
            $rows = $sel->fetchAll(PDO::FETCH_ASSOC);
            $chk = $pdo->prepare('SELECT COUNT(*) FROM products_images WHERE product_id = ?');
            $ins = $pdo->prepare('INSERT INTO products_images (product_id, image_url, sort_order, created_at) VALUES (?, ?, ?, datetime(\"now\"))');
            foreach ($rows as $row) {
                $pid = (int)$row['id']; $url = $row['image_url'];
                $chk->execute([$pid]);
                $count = (int)$chk->fetchColumn();
                if ($count === 0) { $ins->execute([$pid, $url, 0]); }
            }
        } catch (Throwable $e) { /* ignore */ }
    }

    if (in_array('sku', $phave) || in_array('weight', $phave) || in_array('image_url', $phave)) {
        $pdo->beginTransaction();
        try {
            $pdo->exec("CREATE TABLE IF NOT EXISTS products_new (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                slug TEXT NOT NULL UNIQUE,
                category_id INTEGER,
                price REAL NOT NULL DEFAULT 0,
                description TEXT,
                stock INTEGER NOT NULL DEFAULT 0,
                is_active INTEGER NOT NULL DEFAULT 1,
                created_at TEXT NOT NULL DEFAULT (datetime('now')),
                updated_at TEXT NOT NULL DEFAULT (datetime('now')),
                FOREIGN KEY(category_id) REFERENCES categories(id)
            );");
            $pdo->exec("INSERT INTO products_new (id, name, slug, category_id, price, description, stock, is_active, created_at, updated_at)
                        SELECT id, name, slug, category_id, price, description, COALESCE(stock,0), COALESCE(is_active,1), created_at, updated_at FROM products;");
            $pdo->exec("DROP TABLE products;");
            $pdo->exec("ALTER TABLE products_new RENAME TO products;");
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            // ignore drop failure; keep existing columns
        }
    }

    // Products images (gallery)
    $pdo->exec("CREATE TABLE IF NOT EXISTS products_images (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        product_id INTEGER NOT NULL,
        image_url TEXT NOT NULL,
        sort_order INTEGER NOT NULL DEFAULT 0,
        created_at TEXT NOT NULL DEFAULT (datetime('now')),
        FOREIGN KEY(product_id) REFERENCES products(id)
    );");

    // Orders tables
    $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      customer_name TEXT NOT NULL,
      customer_email TEXT NOT NULL,
      customer_phone TEXT NOT NULL,
      total REAL NOT NULL DEFAULT 0,
      status TEXT NOT NULL DEFAULT 'paid',
      created_at TEXT NOT NULL DEFAULT (datetime('now'))
    );");
    $pdo->exec("CREATE TABLE IF NOT EXISTS order_items (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      order_id INTEGER NOT NULL,
      product_name TEXT NOT NULL,
      unit_price REAL NOT NULL DEFAULT 0,
      qty INTEGER NOT NULL DEFAULT 1,
      line_total REAL NOT NULL DEFAULT 0,
      FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE
    );");

    // Sizes tables
  $pdo->exec("CREATE TABLE IF NOT EXISTS sizes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE,
    slug TEXT NOT NULL UNIQUE,
    sort_order INTEGER NOT NULL DEFAULT 0,
    active INTEGER NOT NULL DEFAULT 1
  );");
  $pdo->exec("CREATE TABLE IF NOT EXISTS product_size_stock (
    product_id INTEGER NOT NULL,
    size_id INTEGER NOT NULL,
    stock INTEGER NOT NULL DEFAULT 0,
    PRIMARY KEY(product_id, size_id),
    FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY(size_id) REFERENCES sizes(id) ON DELETE CASCADE
  );");
  // Seed default sizes if empty
  try {
    $sc = (int)$pdo->query("SELECT COUNT(*) FROM sizes")->fetchColumn();
    if ($sc === 0) {
      $ins = $pdo->prepare("INSERT INTO sizes (name, slug, sort_order, active) VALUES (?,?,?,1)");
      $defaults = ['XS','S','M','L','XL'];
      $i = 0; foreach ($defaults as $nm) { $ins->execute([$nm, slugify($nm), $i++]); }
    }
  } catch (Throwable $e) { /* ignore */ }

  // Featured products table (stores up to 3 slots)
    $pdo->exec("CREATE TABLE IF NOT EXISTS featured_products (
        slot INTEGER PRIMARY KEY CHECK(slot IN (1,2,3)),
        product_id INTEGER,
        updated_at TEXT NOT NULL DEFAULT (datetime('now')),
        FOREIGN KEY(product_id) REFERENCES products(id)
    );
    ");

    // Seed demo products if none exist yet
    try {
        $pcount = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
        if ($pcount === 0) {
            // Ensure categories exist, map by name
            $catMap = [];
            $res = $pdo->query("SELECT id, name FROM categories")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($res as $row) { $catMap[$row['name']] = (int)$row['id']; }
            // Create products
            $insP = $pdo->prepare("INSERT INTO products (name, slug, category_id, price, description, sizes, stock, is_active, created_at, updated_at) VALUES (?,?,?,?,?,?,?,1, datetime('now'), datetime('now'))");
            $demo = [
                ['Abaya Élégante Noire', 'abaya-elegante-noire', $catMap['Abayas'] ?? null, 89.00, "Abaya fluide et élégante, parfaite pour toutes les occasions.", 'S,M,L,XL', 25,
                    ['/images/abaya.jpg']
                ],
                ['Ensemble Soirée Dorée', 'ensemble-soiree-doree', $catMap['Ensembles'] ?? null, 219.00, "Ensemble deux pièces raffiné, finitions dorées.", 'S,M,L,XL', 10,
                    ['/images/enssemble.jpg']
                ],
                ['Robe Pagne Wax', 'robe-pagne-wax', $catMap['Robes Pagne'] ?? null, 129.00, "Robe en pagne wax, coupe moderne et confortable.", 'S,M,L', 15,
                    ['/images/pagne.jpg']
                ],
            ];
            $insImg = $pdo->prepare("INSERT INTO products_images (product_id, image_url, sort_order, created_at) VALUES (?,?,?, datetime('now'))");
            foreach ($demo as $d) {
                [$nm,$sl,$cid,$pr,$desc,$sizes,$stock,$imgs] = $d;
                $insP->execute([$nm,$sl,$cid,$pr,$desc,$sizes,$stock]);
                $pid = (int)$pdo->lastInsertId();
                $ord = 0; foreach ($imgs as $u) { $insImg->execute([$pid,$u,$ord++]); }
            }
            // Seed featured if empty
            $fcount = (int)$pdo->query("SELECT COUNT(*) FROM featured_products")->fetchColumn();
            if ($fcount === 0) {
                $ids = $pdo->query("SELECT id FROM products ORDER BY id ASC LIMIT 3")->fetchAll(PDO::FETCH_COLUMN);
                $rf = $pdo->prepare("REPLACE INTO featured_products (slot, product_id, updated_at) VALUES (?,?, datetime('now'))");
                $slot = 1; foreach ($ids as $pid) { $rf->execute([$slot++, (int)$pid]); }
            }
        }
    } catch (Throwable $e) { /* ignore seed errors */ }

    // Navbar categories and settings
    $pdo->exec("CREATE TABLE IF NOT EXISTS navbar_categories (
      category_id INTEGER PRIMARY KEY,
      label TEXT,
      active INTEGER NOT NULL DEFAULT 0,
      FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE CASCADE
    );");
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
      key TEXT PRIMARY KEY,
      value TEXT
    );");
    // ensure default for nav_show_new
    $has = $pdo->prepare("SELECT COUNT(*) FROM settings WHERE key = 'nav_show_new'");
    try { $has->execute(); if ((int)$has->fetchColumn()===0) { $pdo->prepare("INSERT INTO settings (key,value) VALUES ('nav_show_new','1')")->execute(); } } catch (Throwable $e) {}
    // ensure default for low_stock_threshold
    try {
      $has2 = $pdo->prepare("SELECT value FROM settings WHERE key = 'low_stock_threshold'");
      $has2->execute();
      $val = $has2->fetchColumn();
      if ($val === false || $val === null || $val === '') {
        $pdo->prepare("INSERT INTO settings (key,value) VALUES ('low_stock_threshold','3') ON CONFLICT(key) DO UPDATE SET value=excluded.value")->execute();
      }
    } catch (Throwable $e) {}

    // Tags system
  $pdo->exec("CREATE TABLE IF NOT EXISTS tags (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE,
    slug TEXT NOT NULL UNIQUE,
    color_bg TEXT NOT NULL DEFAULT '#e5e7eb',
    color_text TEXT NOT NULL DEFAULT '#111827',
    is_system INTEGER NOT NULL DEFAULT 0
  );");
  $pdo->exec("CREATE TABLE IF NOT EXISTS product_tags (
    product_id INTEGER NOT NULL,
    tag_id INTEGER NOT NULL,
    PRIMARY KEY(product_id, tag_id),
    FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY(tag_id) REFERENCES tags(id) ON DELETE CASCADE
  );");
  // Seed mandatory system tag "Sur commande"
  try {
    $exists = (int)$pdo->query("SELECT COUNT(*) FROM tags WHERE slug='sur-commande'")->fetchColumn();
    if ($exists === 0) {
      $ins = $pdo->prepare("INSERT INTO tags (name, slug, color_bg, color_text, is_system) VALUES (?,?,?,?,1)");
      $ins->execute(['Sur commande','sur-commande','#e2c044','#3b2f17']);
    }
  } catch (Throwable $e) { /* ignore */ }
  // Migration: attach "Sur commande" to made_to_order products
  try {
    $tagId = (int)$pdo->query("SELECT id FROM tags WHERE slug='sur-commande'")->fetchColumn();
    if ($tagId) {
      $ids = $pdo->query("SELECT id FROM products WHERE COALESCE(made_to_order,0)=1")->fetchAll(PDO::FETCH_COLUMN);
      $ins = $pdo->prepare("INSERT OR IGNORE INTO product_tags (product_id, tag_id) VALUES (?, ?)");
      foreach ($ids as $pid) { $ins->execute([(int)$pid, $tagId]); }
    }
  } catch (Throwable $e) { /* ignore */ }

  return $pdo;
}

function slugify(string $text): string {
    $text = preg_replace('~[\p{Pd}\s]+~u', '-', $text);
    $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
    $text = preg_replace('~[^-a-zA-Z0-9]+~', '', $text);
    $text = trim($text, '-');
    $text = strtolower($text);
    return $text ?: 'n-a';
}
