<?php
/** One playable lesson: index.php?page=lesson&code=colors|shapes|letters|numbers */
$page = 'lesson';
$uid = (int) $user['id'];

$lesson = null;
foreach (get_lessons() as $candidate) {
    if ($candidate['code'] === ($_GET['code'] ?? '')) {
        $lesson = $candidate;
        break;
    }
}
if (!$lesson) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = $lesson['title'] . ' lesson';
$learners = get_learners($uid);
$learnerId = pick_learner($learners);
$pickerPage = 'lesson';
$pickerExtra = ['code' => $lesson['code']];

$config = [
    'code'      => $lesson['code'],
    'learnerId' => $learnerId,
    'saveUrl'   => page_url('save'),
    'csrf'      => csrf_token(),
    'items'     => array_map(fn($i) => ['label' => $i['label'], 'detail' => $i['detail']], $lesson['items']),
    'learned'   => $learnerId ? learned_positions($learnerId, $lesson['code']) : [],
];
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;
require __DIR__ . '/../includes/header.php';
?>
<p><a class="back" href="<?= e(page_url('lessons', ['learner' => $learnerId])) ?>">← All lessons</a></p>
<h1><?= e($lesson['title']) ?></h1>
<?php require __DIR__ . '/../includes/learner_picker.php'; ?>
<p class="progress-pill" id="lesson-progress" aria-live="polite">0 / <?= count($lesson['items']) ?> learned</p>

<div class="lesson-cells cells-<?= e($lesson['code']) ?>" id="lesson-grid"></div>

<div class="overlay" id="lesson-overlay" hidden role="dialog" aria-modal="true" aria-label="<?= e($lesson['title']) ?> detail">
  <div class="detail-card">
    <button type="button" class="round-btn" id="detail-close" aria-label="Back to the lesson">←</button>
    <div class="detail-visual" id="detail-visual"></div>
    <div class="detail-name" id="detail-name"></div>
    <div class="detail-caption" id="detail-caption"></div>
    <button type="button" class="btn btn-ghost btn-small" id="detail-speak">🔊 Hear it</button>
    <div class="detail-nav">
      <button type="button" class="btn" id="detail-prev">◀ Previous</button>
      <button type="button" class="btn" id="detail-next">Next ▶</button>
    </div>
  </div>
</div>

<script type="application/json" id="lesson-config"><?= json_encode($config, $jsonFlags) ?></script>
<script src="<?= e(asset('js/common.js')) ?>"></script>
<script src="<?= e(asset('js/lesson.js')) ?>"></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
