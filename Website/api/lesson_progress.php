<?php
/**
 * GET  ?learner_id=5&lesson=colors          -> positions the learner has already opened
 * POST {learner_id, lesson, position}        -> mark one lesson card as learned
 *      lesson = colors | shapes | letters | numbers   (position starts at 1)
 */
require __DIR__ . '/../includes/bootstrap.php';
$method = api_method('GET', 'POST');
$user = api_require_login();
$uid = (int) $user['id'];

if ($method === 'GET') {
    $lid = (int) ($_GET['learner_id'] ?? 0);
    find_learner($uid, $lid) ?: json_error('Learner not found.', 404);
    json_out(['ok' => true, 'learned' => learned_positions($lid, (string) ($_GET['lesson'] ?? ''))]);
}
$in = read_json();
$r = mark_learned($uid, (int) ($in['learner_id'] ?? 0), (string) ($in['lesson'] ?? ''), (int) ($in['position'] ?? 0));
$r['ok'] ? json_out(['ok' => true], 201) : json_error($r['error'], 422);
