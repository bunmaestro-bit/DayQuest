<?php
/**
 * GET                       -> list the teacher's learners (with stars / average)
 * POST {name, age?, gender?} -> add a learner
 * DELETE ?id=5              -> delete a learner and their progress
 */
require __DIR__ . '/../includes/bootstrap.php';
$method = api_method('GET', 'POST', 'DELETE');
$user = api_require_login();
$uid = (int) $user['id'];

if ($method === 'GET') {
    json_out(['ok' => true, 'learners' => get_learners($uid)]);
}
if ($method === 'POST') {
    $in = read_json();
    $r = add_learner($uid, (string) ($in['name'] ?? ''), $in['age'] ?? null, $in['gender'] ?? null);
    $r['ok'] ? json_out(['ok' => true, 'id' => $r['id']], 201) : json_error($r['error'], 422);
}
delete_learner($uid, (int) ($_GET['id'] ?? 0))
    ? json_out(['ok' => true])
    : json_error('Learner not found.', 404);
