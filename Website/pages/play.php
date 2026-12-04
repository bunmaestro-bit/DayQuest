<?php
/** One playable mini-game: index.php?page=play&game=LetterMatch|CountingQuest|ShapeHunt|ColorPop */
$page = 'play';
$uid = (int) $user['id'];

$game = null;
foreach (get_games() as $candidate) {
    if ($candidate['code'] === ($_GET['game'] ?? '')) {
        $game = $candidate;
        break;
    }
}
if (!$game) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = $game['title'];
$learners = get_learners($uid);
$learnerId = pick_learner($learners);
$learner = $learnerId ? find_learner($uid, $learnerId) : null;
$pickerPage = 'play';
$pickerExtra = ['game' => $game['code']];

$config = [
    'game'      => $game['code'],
    'title'     => $game['title'],
    'rounds'    => (int) $game['rounds'],
    'learnerId' => $learnerId,
    'learnerName' => $learner ? $learner['name'] : '',
    'baseStars' => $learner ? (int) $learner['stars'] : 0,
    'saveUrl'   => page_url('save'),
    'csrf'      => csrf_token(),
    'backUrl'   => page_url('activities', ['learner' => $learnerId]),
];
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;
require __DIR__ . '/../includes/header.php';
?>
<p><a class="back" href="<?= e(page_url('activities', ['learner' => $learnerId])) ?>">← All activities</a></p>
<?php require __DIR__ . '/../includes/learner_picker.php'; ?>

<section class="game-stage" id="game-stage" aria-live="polite">
  <noscript><p>This game needs JavaScript. Please turn it on in your browser.</p></noscript>
</section>

<script type="application/json" id="game-config"><?= json_encode($config, $jsonFlags) ?></script>
<script src="<?= e(asset('js/common.js')) ?>"></script>
<script src="<?= e(asset('js/voice.js')) ?>"></script>
<?php if (in_array($game['code'], ['ShapeHunt', 'ColorPop'], true)): ?>
<script src="<?= e(asset('js/owl.js')) ?>"></script>
<?php endif; ?>
<script src="<?= e(asset('js/game.js')) ?>"></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
