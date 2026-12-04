<?php
/**
 * Saves game scores and lesson progress for the browser pages: index.php?page=save
 *
 * It takes an ordinary form post (like the login form) because some free hosts do not
 * pass JSON requests or error pages through to the browser. It always answers HTTP 200
 * with a small JSON body whose "ok" says whether the save worked.
 */
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    json_out(['ok' => false, 'error' => 'Method not allowed.']);
}
try {
    $user = current_user();
    if (!$user || !session_user_exists($user)) {
        json_out(['ok' => false, 'error' => 'You are signed out. Log in again in a new tab, then try saving again.']);
    }
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        // Happens after logging in again. The new token is only readable by this site.
        json_out(['ok' => false, 'error' => 'The page is out of date. Reload it and try again.', 'csrf' => csrf_token()]);
    }
    $uid = (int) $user['id'];
    $learnerId = (int) ($_POST['learner_id'] ?? 0);

    if (($_POST['kind'] ?? '') === 'lesson') {
        json_out(mark_learned($uid, $learnerId, (string) ($_POST['lesson'] ?? ''), (int) ($_POST['position'] ?? 0)));
    }

    // One finished game is saved once, even if "Try saving again" is pressed after a lost reply.
    $play = substr((string) ($_POST['play_id'] ?? ''), 0, 40);
    if ($play !== '' && !empty($_SESSION['saved_plays'][$play])) {
        json_out(['ok' => true]);
    }
    $r = record_score($uid, $learnerId, (string) ($_POST['game'] ?? ''),
                      (int) ($_POST['score'] ?? -1), isset($_POST['total']) ? (int) $_POST['total'] : null);
    if ($r['ok'] && $play !== '') {
        $_SESSION['saved_plays'] = array_slice(($_SESSION['saved_plays'] ?? []) + [$play => true], -30, null, true);
    }
    json_out($r);
} catch (Throwable $ex) {
    error_log('DayQuest save: ' . $ex->getMessage());
    $code = $ex instanceof PDOException ? ' (database error ' . ($ex->errorInfo[1] ?? $ex->getCode()) . ')' : '';
    json_out(['ok' => false, 'error' => "The server could not save this$code."]
             + (APP_DEBUG ? ['debug' => $ex->getMessage()] : []));
}
