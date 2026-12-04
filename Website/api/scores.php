<?php
/**
 * GET  ?learner_id=5                      -> latest score for each game
 * GET  (no learner_id)                    -> recent scores of all learners, with learner_name
 * POST {learner_id, game, score, total?}  -> save a finished game
 *      game = LetterMatch | CountingQuest | ShapeHunt | ColorPop
 */
require __DIR__ . '/../includes/bootstrap.php';
$method = api_method('GET', 'POST');
$user = api_require_login();
$uid = (int) $user['id'];

if ($method === 'GET') {
    $lid = (int) ($_GET['learner_id'] ?? 0);
    if ($lid === 0) {
        json_out(['ok' => true, 'recent' => recent_scores($uid, (int) ($_GET['limit'] ?? 20))]);
    }
    find_learner($uid, $lid) ?: json_error('Learner not found.', 404);
    json_out(['ok' => true, 'scores' => latest_scores($lid)]);
}
$in = read_json();
try {
    $r = record_score($uid, (int) ($in['learner_id'] ?? 0), (string) ($in['game'] ?? ''),
                      (int) ($in['score'] ?? -1), isset($in['total']) ? (int) $in['total'] : null);
} catch (PDOException $ex) {
    error_log('DayQuest score save: ' . $ex->getMessage());
    // The database error number is safe to show and tells exactly what is wrong.
    $code = $ex->errorInfo[1] ?? $ex->getCode();
    json_out(['ok' => false, 'error' => "The score could not be saved (database error $code)."]
             + (APP_DEBUG ? ['debug' => $ex->getMessage()] : []), 500);
}
$r['ok'] ? json_out(['ok' => true], 201) : json_error($r['error'], 422);
