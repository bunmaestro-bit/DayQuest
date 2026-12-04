<?php
/** GET ?learner_id=5 -> stars, activities done, average %, latest scores, lessons learned */
require __DIR__ . '/../includes/bootstrap.php';
api_method('GET');
$user = api_require_login();
$learner = find_learner((int) $user['id'], (int) ($_GET['learner_id'] ?? 0)) ?: json_error('Learner not found.', 404);
json_out([
    'ok'      => true,
    'learner' => $learner,
    'scores'  => latest_scores((int) $learner['learner_id']),
    'lessons' => lesson_counts((int) $learner['learner_id']),
]);
