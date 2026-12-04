<?php
$page = 'lessons';
$pageTitle = 'Lessons';
$uid = (int) $user['id'];
$lessons = get_lessons();
$learners = get_learners($uid);
$learnerId = pick_learner($learners);
$pickerPage = 'lessons';

$learnedByLesson = [];
if ($learnerId) {
    foreach (lesson_counts($learnerId) as $c) {
        $learnedByLesson[(int) $c['id']] = (int) $c['learned'];
    }
}
$meta = [
    'colors'  => ['c-pink',   '🎨', 'Tap a paint splash to learn each color.'],
    'shapes'  => ['c-blue',   '🔷', 'Meet circles, stars, hearts and more.'],
    'letters' => ['c-yellow', '🔤', 'A to Z, with a picture word for each.'],
    'numbers' => ['c-purple', '🔢', 'Count from one to ten.'],
];
require __DIR__ . '/../includes/header.php';
?>
<h1>Lessons</h1>
<p class="muted">Open a lesson and tap a card to learn it, just like in the app.</p>
<?php require __DIR__ . '/../includes/learner_picker.php'; ?>

<div class="cards4">
<?php foreach ($lessons as $lesson): [$cls, $icon, $blurb] = $meta[$lesson['code']] ?? ['c-blue', '📚', '']; ?>
  <a class="card <?= e($cls) ?>" href="<?= e(page_url('lesson', ['code' => $lesson['code'], 'learner' => $learnerId])) ?>">
    <div class="icon"><?= $icon ?></div>
    <h3><?= e($lesson['title']) ?></h3>
    <p><?= e($blurb) ?></p>
    <p class="count-line">
      <?php if ($learnerId): ?>
        <b><?= (int) ($learnedByLesson[(int) $lesson['id']] ?? 0) ?> / <?= count($lesson['items']) ?></b> learned
      <?php else: ?>
        <b><?= count($lesson['items']) ?></b> cards
      <?php endif; ?>
    </p>
  </a>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
