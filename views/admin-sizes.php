<?php
require_once __DIR__ . '/../includes/admin-header.php';
require_once __DIR__ . '/../lib/sqlite.php';
$pdo = db();

$errors = [];
$flash = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';
  if ($action === 'create' || $action === 'update') {
    $name = trim($_POST['name'] ?? '');
    $slug = slugify($name);
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    $active = isset($_POST['active']) ? 1 : 0;
    $id = (int)($_POST['id'] ?? 0);
    if ($name === '') { $errors[] = 'Le nom est requis'; }
    if (!$errors) {
      try {
        if ($action === 'create') {
          $st = $pdo->prepare('INSERT INTO sizes (name, slug, sort_order, active) VALUES (?,?,?,?)');
          $st->execute([$name,$slug,$sort_order,$active]);
          $flash = 'Taille créée.';
        } else {
          $st = $pdo->prepare('UPDATE sizes SET name=?, slug=?, sort_order=?, active=? WHERE id=?');
          $st->execute([$name,$slug,$sort_order,$active,$id]);
          $flash = 'Taille mise à jour.';
        }
      } catch (Throwable $e) {
        $errors[] = 'Erreur: ' . htmlspecialchars($e->getMessage());
      }
    }
  } elseif ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    try {
      $pdo->prepare('DELETE FROM product_size_stock WHERE size_id=?')->execute([$id]);
      $pdo->prepare('DELETE FROM sizes WHERE id=?')->execute([$id]);
      $flash = 'Taille supprimée.';
    } catch (Throwable $e) {
      $errors[] = 'Erreur: ' . htmlspecialchars($e->getMessage());
    }
  } elseif ($action === 'reorder') {
    $ids = $_POST['ids'] ?? [];
    $i=0; $up = $pdo->prepare('UPDATE sizes SET sort_order=? WHERE id=?');
    foreach ($ids as $sid) { $up->execute([$i++, (int)$sid]); }
    $flash = 'Ordre mis à jour.';
  }
}

$sizes = $pdo->query('SELECT id, name, slug, sort_order, active FROM sizes ORDER BY sort_order ASC, name ASC')->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="container mx-auto px-4 py-10">
  <h1 class="text-2xl font-display mb-6">Tailles</h1>

  <?php if ($flash): ?>
    <div class="mb-4 p-3 rounded border border-emerald-700 text-emerald-800 bg-emerald-50"><?= htmlspecialchars($flash) ?></div>
  <?php endif; ?>
  <?php if ($errors): ?>
    <div class="mb-4 p-3 rounded border border-red-700 text-red-800 bg-red-50"><?php foreach($errors as $e){ echo '<div>'.htmlspecialchars($e).'</div>'; } ?></div>
  <?php endif; ?>

  <section class="mb-8">
    <h2 class="text-xl font-semibold mb-3">Créer une taille</h2>
    <form method="post" class="grid md:grid-cols-4 gap-3 items-end">
      <input type="hidden" name="action" value="create" />
      <div>
        <label class="block text-sm mb-1">Nom</label>
        <input name="name" class="w-full px-3 py-2 border border-border bg-background" placeholder="Ex: M" required />
      </div>
      <div>
        <label class="block text-sm mb-1">Ordre</label>
        <input name="sort_order" type="number" min="0" class="w-full px-3 py-2 border border-border bg-background" value="0" />
      </div>
      <div>
        <label class="inline-flex items-center gap-2 mt-6">
          <input type="checkbox" name="active" checked />
          <span>Active</span>
        </label>
      </div>
      <div>
        <button class="px-4 py-2 bg-foreground text-background">Ajouter</button>
      </div>
    </form>
  </section>

  <section>
    <h2 class="text-xl font-semibold mb-3">Liste des tailles</h2>
    <div class="overflow-auto">
      <table class="w-full text-sm border-collapse">
        <thead>
          <tr class="text-left border-b border-border">
            <th class="py-2 pr-3">#</th>
            <th class="py-2 pr-3">Nom</th>
            <th class="py-2 pr-3">Slug</th>
            <th class="py-2 pr-3">Ordre</th>
            <th class="py-2 pr-3">Active</th>
            <th class="py-2 pr-3">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($sizes as $s): ?>
            <tr class="border-b border-border">
              <td class="py-2 pr-3"><?= (int)$s['id'] ?></td>
              <td class="py-2 pr-3">
                <form method="post" class="flex items-center gap-2">
                  <input type="hidden" name="action" value="update" />
                  <input type="hidden" name="id" value="<?= (int)$s['id'] ?>" />
                  <input name="name" value="<?= htmlspecialchars($s['name']) ?>" class="px-2 py-1 border border-border bg-background" />
                  <input name="sort_order" type="number" value="<?= (int)$s['sort_order'] ?>" class="w-16 px-2 py-1 border border-border bg-background" />
                  <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="active" <?= ((int)$s['active']===1)?'checked':'' ?> />
                    <span>Active</span>
                  </label>
                  <button class="px-2 py-1 border border-border">Enregistrer</button>
                </form>
              </td>
              <td class="py-2 pr-3 text-foreground/70"><?= htmlspecialchars($s['slug']) ?></td>
              <td class="py-2 pr-3"><?= (int)$s['sort_order'] ?></td>
              <td class="py-2 pr-3"><?= ((int)$s['active']===1)?'Oui':'Non' ?></td>
              <td class="py-2 pr-3">
                <form method="post" onsubmit="return confirm('Supprimer cette taille ?');" style="display:inline-block">
                  <input type="hidden" name="action" value="delete" />
                  <input type="hidden" name="id" value="<?= (int)$s['id'] ?>" />
                  <button class="px-2 py-1 border border-border text-red-700">Supprimer</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
