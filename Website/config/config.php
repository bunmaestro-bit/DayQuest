<?php
/**
 * DayQuest configuration.
 *
 * Defaults match a fresh XAMPP install (MySQL user "root", empty password) but
 * debug output is OFF, so a copy that is uploaded to a web host is safe by default.
 *
 * Override any value WITHOUT editing this file, in one of two ways:
 *   1. create config/config.local.php (git-ignored) and define() the constants, or
 *   2. set environment variables (DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS, APP_DEBUG).
 * See config/config.local.example.php and DEPLOYMENT.md.
 */
if (is_file(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}

/** Environment variable with a fallback. */
function env_or(string $key, string $default): string
{
    $v = getenv($key);
    return ($v === false || $v === '') ? $default : $v;
}

defined('DB_HOST')   || define('DB_HOST', env_or('DB_HOST', 'localhost'));
defined('DB_PORT')   || define('DB_PORT', env_or('DB_PORT', '3306'));
defined('DB_NAME')   || define('DB_NAME', env_or('DB_NAME', 'dayquest'));
defined('DB_USER')   || define('DB_USER', env_or('DB_USER', 'root'));
defined('DB_PASS')   || define('DB_PASS', env_or('DB_PASS', ''));
defined('APP_NAME')  || define('APP_NAME', 'DayQuest');
defined('APP_DEBUG') || define('APP_DEBUG', in_array(strtolower(env_or('APP_DEBUG', 'false')), ['1', 'true', 'on', 'yes'], true));

// BASE_URL is detected from the folder name, e.g. "/dayquest" under htdocs ("" on a domain root).
if (!defined('BASE_URL')) {
    $docRoot = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
    $appRoot = str_replace('\\', '/', (string) realpath(__DIR__ . '/..'));
    $base = ($docRoot !== '' && strpos($appRoot, $docRoot) === 0)
        ? substr($appRoot, strlen($docRoot))
        : '';
    define('BASE_URL', rtrim($base, '/'));
}

error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');

/** True when the request arrived over HTTPS (also behind a host's proxy / CDN). */
function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443');
}

if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => is_https(),
    ]);
    session_start();
}
