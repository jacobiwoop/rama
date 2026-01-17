<?php
require_once __DIR__ . '/../includes/admin-header.php';
require_once __DIR__ . '/../lib/sqlite.php';
$pdo = db();

$errors = [];
$flash = null;

// Create / Update tag
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';
  if ($action === 'create' || $action === 'update') {
    $name = trim($_POST['name'] ?? '');
    $slug = slugify($name);
    $color_bg = trim($_POST['color_bg'] ?? '#e5e7eb');
    $color_text = trim($_POST['color_text'] ?? '#111827');
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if ($name === '') $errors[] = 'Le nom du tag est requis';
    if (!$errors) {
      try {
        if ($action === 'create') {
          $st = $pdo->prepare("INSERT INTO tags (name, slug, color_bg, color_text, is_system) VALUES (?,?,?,?,0)");
          $st->execute([$name,$slug,$color_bg,$color_text]);
          $flash = 'Tag créé.';
        } else {
          // Do not allow editing slug of system tag name 'Sur commande'? allow name but keep is_system
          $st = $pdo->prepare("UPDATE tags SET name=?, slug=?, color_bg=?, color_text=? WHERE id=?");
          $st->execute([$name,$slug,$color_bg,$color_text,$id]);
          $flash = 'Tag mis à jour.';
        }
      } catch (Throwable $e) {
        $errors[] = 'Erreur: ' . htmlspecialchars($e->getMessage());
      }
    }
  } elseif ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    try {
      // prevent delete if system
      $is_sys = (int)$pdo->prepare('SELECT is_system FROM tags WHERE id=?')->execute([$id]) ?: 0;
    } catch (Throwable $e) {}
    try {
      $row = $pdo->prepare('SELECT is_system FROM tags WHERE id=?');
      $row->execute([$id]);
      $isSystem = (int)($row->fetchColumn() ?: 0);
      if ($isSystem) {
        $errors[] = 'Impossible de supprimer un tag système.';
      } else {
        $pdo->prepare('DELETE FROM product_tags WHERE tag_id = ?')->execute([$id]);
        $pdo->prepare('DELETE FROM tags WHERE id = ?')->execute([$id]);
        $flash = 'Tag supprimé.';
      }
    } catch (Throwable $e) {
      $errors[] = 'Erreur: ' . htmlspecialchars($e->getMessage());
    }
  }
}

$tags = $pdo->query('SELECT id, name, slug, color_bg, color_text, is_system FROM tags ORDER BY is_system DESC, name ASC')->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="container mx-auto px-4 py-10">
  <h1 class="text-2xl font-display mb-6">Tags</h1>

  <?php if ($flash): ?>
    <div class="mb-4 p-3 rounded border border-emerald-700 text-emerald-800 bg-emerald-50"><?= htmlspecialchars($flash) ?></div>
  <?php endif; ?>
  <?php if ($errors): ?>
    <div class="mb-4 p-3 rounded border border-red-700 text-red-800 bg-red-50"><?php foreach($errors as $e){ echo '<div>'.htmlspecialchars($e).'</div>'; } ?></div>
  <?php endif; ?>

  <section class="mb-8">
    <h2 class="text-xl font-semibold mb-3">Créer un tag</h2>
    <form method="post" class="grid md:grid-cols-4 gap-3 items-end">
      <input type="hidden" name="action" value="create" />
      <div>
        <label class="block text-sm mb-1">Nom</label>
        <input name="name" class="w-full px-3 py-2 border border-border bg-background" placeholder="Ex: Nouveau" required />
      </div>
      <div>
        <label class="block text-sm mb-1">Couleur fond</label>
        <input name="color_bg" type="color" value="#e2c044" class="w-12 h-10 p-0 border border-border" />
      </div>
      <div>
        <label class="block text-sm mb-1">Couleur texte</label>
        <input name="color_text" type="color" value="#3b2f17" class="w-12 h-10 p-0 border border-border" />
      </div>
      <div>
        <button type="submit" class="px-4 py-2 bg-foreground text-background">Ajouter</button>
      </div>
    </form>
  </section>

  <section>
    <h2 class="text-xl font-semibold mb-3">Liste des tags</h2>
    <div class="overflow-auto">
      <table class="w-full text-sm border-collapse">
        <thead>
          <tr class="text-left border-b border-border">
            <th class="py-2 pr-3">#</th>
            <th class="py-2 pr-3">Nom</th>
            <th class="py-2 pr-3">Slug</th>
            <th class="py-2 pr-3">Aperçu</th>
            <th class="py-2 pr-3">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($tags as $t): ?>
            <tr class="border-b border-border">
              <td class="py-2 pr-3"><?= (int)$t['id'] ?></td>
              <td class="py-2 pr-3">
                <form method="post" class="flex items-center gap-2">
                  <input type="hidden" name="action" value="update" />
                  <input type="hidden" name="id" value="<?= (int)$t['id'] ?>" />
                  <input name="name" value="<?= htmlspecialchars($t['name']) ?>" class="px-2 py-1 border border-border bg-background" />
                  <input name="color_bg" type="color" value="<?= htmlspecialchars($t['color_bg']) ?>" class="w-8 h-8 p-0 border border-border" />
                  <input name="color_text" type="color" value="<?= htmlspecialchars($t['color_text']) ?>" class="w-8 h-8 p-0 border border-border" />
                  <button class="px-2 py-1 border border-border">Enregistrer</button>
                </form>
              </td>
              <td class="py-2 pr-3 text-foreground/70"><?= htmlspecialchars($t['slug']) ?><?= ((int)$t['is_system'])? ' (système)' : '' ?></td>
              <td class="py-2 pr-3">
                <span style="display:inline-block;padding:2px 6px;border-radius:4px;background:<?= htmlspecialchars($t['color_bg']) ?>;color:<?= htmlspecialchars($t['color_text']) ?>;">Badge</span>
              </td>
              <td class="py-2 pr-3">
                <?php if (!(int)$t['is_system']): ?>
                  <form method="post" onsubmit="return confirm('Supprimer ce tag ?');" style="display:inline-block">
                    <input type="hidden" name="action" value="delete" />
                    <input type="hidden" name="id" value="<?= (int)$t['id'] ?>" />
                    <button class="px-2 py-1 border border-border text-red-700">Supprimer</button>
                  </form>
                <?php else: ?>
                  <span class="text-foreground/60">Protégé</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
