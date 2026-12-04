<?php
$page = 'learners';
$pageTitle = 'Learner Record';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $r = add_learner((int) $user['id'], $_POST['name'] ?? '', $_POST['age'] ?? null, $_POST['gender'] ?? null);
        flash($r['ok'] ? 'success' : 'error', $r['ok'] ? 'Learner added.' : $r['error']);
    } elseif ($action === 'delete') {
        $ok = delete_learner((int) $user['id'], (int) ($_POST['id'] ?? 0));
        flash($ok ? 'success' : 'error', $ok ? 'Learner and their progress were deleted.' : 'Learner not found.');
    }
    redirect(page_url('learners'));
}

$learners = get_learners((int) $user['id']);
require __DIR__ . '/../includes/header.php';
?>
<h1>Learner Record</h1>

<section class="panel">
  <h2>+ Add a learner</h2>
  <form method="post" class="inline-form" novalidate data-validate>
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="add">
    <label>Name <input type="text" id="name" name="name" maxlength="100" required data-label="the learner's name"></label>
    <label>Age <input type="number" id="age" name="age" min="1" max="18" value="5" data-label="Age"></label>
    <label>Gender
      <select name="gender" id="gender" required data-label="a gender">
        <?php foreach (GENDERS as $g): ?><option><?= e($g) ?></option><?php endforeach; ?>
      </select>
    </label>
    <button class="btn btn-small" type="submit">Add</button>
  </form>
</section>

<section class="panel">
  <?php if (!$learners): ?>
    <p class="muted">No learners yet. Add your first one above.</p>
  <?php else: ?>
    <div class="table-wrap">
    <table class="stack">
      <thead><tr><th>Name</th><th>Age</th><th>Gender</th><th>⭐ Stars</th><th>Activities</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($learners as $l): ?>
        <tr>
          <td data-label="Name"><a href="<?= e(page_url('progress', ['learner' => $l['learner_id']])) ?>"><b><?= e($l['name']) ?></b></a></td>
          <td data-label="Age"><?= e($l['age'] ?? '—') ?></td>
          <td data-label="Gender"><?= e($l['gender'] ?? '—') ?></td>
          <td data-label="Stars"><?= e($l['stars']) ?></td>
          <td data-label="Activities"><?= e($l['activities_done']) ?></td>
          <td class="actions">
            <form method="post" data-confirm="Permanently remove <?= e($l['name']) ?> and their progress?">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int) $l['learner_id'] ?>">
              <button class="link-danger" type="submit">🗑 Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
