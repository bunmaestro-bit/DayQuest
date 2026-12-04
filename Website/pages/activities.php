<?php
$page = 'activities';
$pageTitle = 'Activities';
$uid = (int) $user['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $r = record_score($uid, (int) ($_POST['learner_id'] ?? 0), (string) ($_POST['game'] ?? ''), (int) ($_POST['score'] ?? 0));
    flash($r['ok'] ? 'success' : 'error', $r['ok'] ? 'Score saved. Stars added!' : $r['error']);
    redirect(page_url('activities'));
}

$games = get_games();
$learners = get_learners($uid);
$learnerId = pick_learner($learners);
$pickerPage = 'activities';
$demo = [
    'CountingQuest' => ['g1', '🦆 🦆 🦆 🦆 🦆', '"How many little ducks do you see?"'],
    'LetterMatch'   => ['g2', '🐱', '"Which letter is for Cat?"'],
    'ColorPop'      => ['g3', '🔵', '"Tap the Blue circle!"'],
    'ShapeHunt'     => ['g4', '⭐', '"Find the Star!"'],
];
require __DIR__ . '/../includes/header.php';
?>
<h1>Activities</h1>
<p class="muted">Four five-round mini-games. Every correct answer earns a star. Pick a game to play it right here.</p>
<?php require __DIR__ . '/../includes/learner_picker.php'; ?>

<div class="cards4">
<?php foreach ($games as $g): [$cls, $emoji, $q] = $demo[$g['code']] ?? ['g1', '🎮', '']; ?>
  <a class="game game-link <?= e($cls) ?>" href="<?= e(page_url('play', ['game' => $g['code'], 'learner' => $learnerId])) ?>">
    <div class="demo"><?= $emoji ?></div>
    <h3><?= e($g['title']) ?></h3>
    <p><?= e($q) ?></p>
    <span class="play-cta">▶ Play</span>
  </a>
<?php endforeach; ?>
</div>

<section class="panel">
  <h2>Recent scores</h2>
  <?php $scoreRows = recent_scores($uid, 10); $highlightLearner = $learnerId; require __DIR__ . '/../includes/scores_table.php'; ?>
</section>

<section class="panel">
  <details>
    <summary><b>Played on the tablet instead? Record a game result by hand</b></summary>
    <?php if (!$learners): ?>
      <p class="muted">Add a learner first, then record their score here.</p>
    <?php else: ?>
    <form method="post" class="inline-form form-spaced" novalidate data-validate>
      <?= csrf_field() ?>
      <label>Who played?
        <select name="learner_id" id="learner_id" required data-label="a learner">
          <?php foreach ($learners as $l): ?><option value="<?= (int) $l['learner_id'] ?>"><?= e($l['name']) ?></option><?php endforeach; ?>
        </select>
      </label>
      <label>Game
        <select name="game" id="game" required data-label="a game">
          <?php foreach ($games as $g): ?><option value="<?= e($g['code']) ?>"><?= e($g['title']) ?></option><?php endforeach; ?>
        </select>
      </label>
      <label>Score (out of 5) <input type="number" id="score" name="score" min="0" max="5" value="5" required data-label="Score"></label>
      <button class="btn btn-small" type="submit">Save</button>
    </form>
    <?php endif; ?>
  </details>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
