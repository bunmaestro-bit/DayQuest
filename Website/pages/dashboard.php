<?php
$page = 'dashboard';
$pageTitle = 'Dashboard';
require __DIR__ . '/../includes/header.php';
?>
<section class="dash-hero">
  <h1>Good Day, <?= e(teacher_name($user)) ?>!</h1>
  <p class="muted">Ready for today's class?</p>
</section>
<div class="cards4">
  <a class="card c-blue"   href="<?= e(page_url('lessons')) ?>"><div class="icon">📚</div><h3>Lessons</h3><p>Play colors, shapes, letters and numbers.</p></a>
  <a class="card c-yellow" href="<?= e(page_url('activities')) ?>"><div class="icon">🎮</div><h3>Activities</h3><p>Play the four mini-games online.</p></a>
  <a class="card c-pink"   href="<?= e(page_url('learners')) ?>"><div class="icon">👧</div><h3>Learners</h3><p>Your class record.</p></a>
  <a class="card c-purple" href="<?= e(page_url('progress')) ?>"><div class="icon">📊</div><h3>Progress</h3><p>Stars, averages and recent scores.</p></a>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
