<?php
require_once __DIR__ . '/../includes/admin-header.php';
require_once __DIR__ . '/../lib/sqlite.php';
$pdo = db();

$flash = null;
$errors = [];

// Helper to get setting
function get_setting($pdo, $key, $default = '') {
  $st = $pdo->prepare('SELECT value FROM settings WHERE key = ?');
  try { $st->execute([$key]); $v = $st->fetchColumn(); } catch (Throwable $e) { $v = null; }
  return ($v === false || $v === null) ? $default : (string)$v;
}

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $fields = [
    'whatsapp_number',
    'facebook_url',
    'instagram_url',
    'tiktok_url',
    'linkedin_url',
  ];
  $up = $pdo->prepare('INSERT INTO settings (key,value) VALUES (?,?) ON CONFLICT(key) DO UPDATE SET value=excluded.value');
  try {
    $pdo->beginTransaction();
    
    // Handle logo upload
    if (!empty($_FILES['logo_file']) && $_FILES['logo_file']['error'] === UPLOAD_ERR_OK) {
      $tmp = $_FILES['logo_file']['tmp_name'];
      $nameOrig = basename($_FILES['logo_file']['name']);
      $finfo = new finfo(FILEINFO_MIME_TYPE);
      $mime = $finfo->file($tmp);
      $allowed = ['image/jpeg'=>'.jpg','image/png'=>'.png','image/webp'=>'.webp','image/svg+xml'=>'.svg'];
      if (!isset($allowed[$mime])) {
        $errors[] = 'Format d\'image non supporté (jpeg, png, webp, svg)';
      } else {
        $uploadsDir = __DIR__ . '/../uploads/branding';
        if (!is_dir($uploadsDir)) { mkdir($uploadsDir, 0777, true); }
        $base = pathinfo($nameOrig, PATHINFO_FILENAME);
        $ext = $allowed[$mime];
        $safe = preg_replace('~[^a-zA-Z0-9_-]+~','-', $base);
        $filename = 'logo' . $ext;
        $destPath = $uploadsDir . '/' . $filename;
        if (move_uploaded_file($tmp, $destPath)) {
          $logo_url = '/uploads/branding/' . $filename;
          $up->execute(['site_logo', $logo_url]);
        } else {
          $errors[] = "Échec de l'upload du logo";
        }
      }
    }
    
    foreach ($fields as $k) {
      $val = trim($_POST[$k] ?? '');
      $up->execute([$k, $val]);
    }
    $pdo->commit();
    $flash = 'Paramètres enregistrés avec succès.';
  } catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    $errors[] = 'Erreur lors de l\'enregistrement: ' . htmlspecialchars($e->getMessage());
  }
}

$whatsapp = get_setting($pdo, 'whatsapp_number');
$facebook = get_setting($pdo, 'facebook_url');
$instagram = get_setting($pdo, 'instagram_url');
$tiktok = get_setting($pdo, 'tiktok_url');
$linkedin = get_setting($pdo, 'linkedin_url');
$site_logo = get_setting($pdo, 'site_logo', '/images/logo.png');
?>

<main class="container mx-auto px-4 py-10">
  <h1 class="text-2xl font-display mb-6">Paramètres</h1>

  <?php if ($flash): ?>
    <div class="mb-4 p-3 rounded border border-emerald-700 text-emerald-800 bg-emerald-50">
      <?= htmlspecialchars($flash) ?>
    </div>
  <?php endif; ?>
  <?php if ($errors): ?>
    <div class="mb-4 p-3 rounded border border-red-700 text-red-800 bg-red-50">
      <?= implode('<br>', array_map('htmlspecialchars', $errors)) ?>
    </div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-6">
    <div class="md:col-span-2">
      <label class="block text-sm mb-1">Logo du site</label>
      <div class="border-2 border-dashed border-border rounded-sm bg-background/50 p-3 flex flex-col items-center justify-center text-foreground/60 hover:bg-background/70 transition-colors relative">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mb-1"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
        <div class="text-xs">Glisser-déposer ou cliquer pour choisir</div>
        <input id="logo_file" name="logo_file" type="file" accept="image/*" class="opacity-0 absolute inset-0 w-full h-full cursor-pointer" />
      </div>
      <p class="text-xs text-muted-foreground mt-1">Formats: jpg, png, webp, svg</p>
      <?php if (!empty($site_logo)): ?>
        <div class="mt-3 flex items-center gap-3">
          <div class="text-xs text-foreground/70">Logo actuel:</div>
          <img src="<?= htmlspecialchars($site_logo) ?>" alt="Logo" style="max-width:80px;max-height:80px;" />
        </div>
      <?php endif; ?>
    </div>
    
    <div>
      <label class="block text-sm mb-1">Numéro WhatsApp (format international, chiffres uniquement)</label>
      <input type="text" name="whatsapp_number" value="<?= htmlspecialchars($whatsapp) ?>" class="w-full px-3 py-2 border border-border bg-background text-foreground" placeholder="33612345678" />
      <p class="text-xs text-muted-foreground mt-1">Ex: 33612345678 pour +33 6 12 34 56 78</p>
    </div>

    <div>
      <label class="block text-sm mb-1">Instagram URL</label>
      <input type="url" name="instagram_url" value="<?= htmlspecialchars($instagram) ?>" class="w-full px-3 py-2 border border-border bg-background text-foreground" placeholder="https://instagram.com/votrecompte" />
    </div>

    <div>
      <label class="block text-sm mb-1">Facebook URL</label>
      <input type="url" name="facebook_url" value="<?= htmlspecialchars($facebook) ?>" class="w-full px-3 py-2 border border-border bg-background text-foreground" placeholder="https://facebook.com/votrepage" />
    </div>

    <div>
      <label class="block text-sm mb-1">TikTok URL</label>
      <input type="url" name="tiktok_url" value="<?= htmlspecialchars($tiktok) ?>" class="w-full px-3 py-2 border border-border bg-background text-foreground" placeholder="https://www.tiktok.com/@votrecompte" />
    </div>

    <div>
      <label class="block text-sm mb-1">LinkedIn URL</label>
      <input type="url" name="linkedin_url" value="<?= htmlspecialchars($linkedin) ?>" class="w-full px-3 py-2 border border-border bg-background text-foreground" placeholder="https://www.linkedin.com/company/votrepage" />
    </div>

    <div class="md:col-span-2">
      <button type="submit" class="px-4 py-2 bg-foreground text-background hover:bg-foreground/90">Enregistrer</button>
      <a href="/tower-mediaforester" class="ml-2 text-sm underline">Retour admin</a>
    </div>
  </form>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
