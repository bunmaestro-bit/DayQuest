<?php
$page = 'progress';
$pageTitle = 'Progress Monitoring';
$uid = (int) $user['id'];
$learners = get_learners($uid);

$selected = null;
if ($learners) {
    $wanted = (int) ($_GET['learner'] ?? $learners[0]['learner_id']);
    $selected = find_learner($uid, $wanted) ?? $learners[0];
}
require __DIR__ . '/../includes/header.php';
?>
<h1>Progress Monitoring</h1>

<?php if (!$selected): ?>
  <section class="panel center">
    <p>No learners yet.<br>Add a learner first to see their progress.</p>
    <a class="btn btn-small" href="<?= e(page_url('learners')) ?>">Add a learner</a>
  </section>
<?php else: ?>
  <p class="muted">Tap a learner to view their progress</p>
  <div class="report wide">
    <?php foreach ($learners as $l): ?>
      <a class="learner-row <?= (int) $l['learner_id'] === (int) $selected['learner_id'] ? 'active' : '' ?>"
         href="<?= e(page_url('progress', ['learner' => $l['learner_id']])) ?>">
        <span class="avatar a<?= ($l['learner_id'] % 3) + 1 ?>"><?= e(mb_strtoupper(mb_substr($l['name'], 0, 1))) ?></span>
        <div><b><?= e($l['name']) ?></b><small>Age <?= e($l['age'] ?? '—') ?> · <?= e($l['gender'] ?? '—') ?></small></div>
        <em>⭐ <?= e($l['stars']) ?></em>
      </a>
    <?php endforeach; ?>

    <div class="scorebox">
      <div class="mini"><small>Activities done</small><b><?= e($selected['activities_done']) ?> <span class="stars">⭐ <?= e($selected['stars']) ?> stars</span></b></div>
      <div class="mini"><small>Average score</small><b><?= $selected['activities_done'] ? e($selected['average_score_pct']) . '%' : '—' ?></b></div>
    </div>

    <div class="recent">
      <small>LATEST SCORES FOR <?= e(mb_strtoupper($selected['name'])) ?></small>
      <?php foreach (latest_scores((int) $selected['learner_id']) as $s): ?>
        <p><?= e($s['title']) ?> <b><?= $s['score'] === null ? 'Not played yet' : e($s['score'] . '/' . $s['total']) ?></b></p>
      <?php endforeach; ?>
    </div>

    <div class="recent">
      <small>LESSONS LEARNED</small>
      <?php foreach (lesson_counts((int) $selected['learner_id']) as $c): ?>
        <p><?= e($c['title']) ?> <b><?= e($c['learned']) ?> / <?= e($c['total']) ?></b></p>
      <?php endforeach; ?>
    </div>
  </div>

  <section class="panel">
    <h2>Recent scores: who played</h2>
    <?php $scoreRows = recent_scores($uid, 15); $highlightLearner = (int) $selected['learner_id']; require __DIR__ . '/../includes/scores_table.php'; ?>
  </section>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
