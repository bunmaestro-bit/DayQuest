<?php
/** Loaded by index.php and every api/ endpoint. */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/repository.php';

/** Basic hardening headers for every page and API response. */
if (PHP_SAPI !== 'cli' && !headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    // Microphone is only needed by this site itself (voice answers in Letter Match and Counting Quest).
    header('Permissions-Policy: microphone=(self), camera=(), geolocation=()');
    if (is_https()) {
        header('Strict-Transport-Security: max-age=15552000');
    }
}

/** Friendly message instead of a raw stack trace (e.g. when MySQL is not running). */
set_exception_handler(function (Throwable $ex) {
    // Always keep the real reason in the server's error log, even when debug output is off.
    error_log('DayQuest: ' . get_class($ex) . ': ' . $ex->getMessage() . ' in ' . $ex->getFile() . ':' . $ex->getLine());
    http_response_code(500);
    $isApi = strpos($_SERVER['SCRIPT_NAME'] ?? '', '/api/') !== false;
    $msg = 'Something went wrong. Is MySQL running and is the database imported? (see the README)';
    if ($isApi) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => $msg] + (APP_DEBUG ? ['debug' => $ex->getMessage()] : []));
    } else {
        echo '<div style="font-family:sans-serif;max-width:560px;margin:24px auto;padding:16px;background:#fff;border:2px solid #f3a6a6;border-radius:16px">'
           . '<h2>DayQuest hit a problem</h2><p>' . e($msg) . '</p>'
           . (APP_DEBUG ? '<pre style="white-space:pre-wrap">' . e($ex->getMessage()) . '</pre>' : '') . '</div>';
    }
});
