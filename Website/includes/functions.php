<?php
/** Small helpers shared by pages and the API. */

/* Fallbacks so the site still runs on a minimal PHP build without the mbstring extension. */
if (!function_exists('mb_strlen')) {
    function mb_strlen($s, $enc = null) { return preg_match_all('/./su', (string) $s); }
}
if (!function_exists('mb_substr')) {
    function mb_substr($s, $start, $len = null, $enc = null) {
        preg_match_all('/./su', (string) $s, $m);
        return implode('', $len === null ? array_slice($m[0], $start) : array_slice($m[0], $start, $len));
    }
}
if (!function_exists('mb_strtoupper')) {
    function mb_strtoupper($s, $enc = null) { return strtoupper((string) $s); }
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $path = ltrim($path, '/');
    $file = __DIR__ . '/../assets/' . $path;
    // The version number changes when the file changes, so devices never keep an old copy.
    return url('assets/' . $path) . (is_file($file) ? '?v=' . filemtime($file) : '');
}

function page_url(string $page, array $query = []): string
{
    $query = ['page' => $page] + $query;
    return url('index.php?' . http_build_query($query));
}

function redirect(string $location)
{
    header('Location: ' . $location);
    exit;
}

/* ---------- flash messages ---------- */
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function render_flash(): void
{
    foreach ($_SESSION['flash'] ?? [] as $f) {
        echo '<div class="flash flash-' . e($f['type']) . '">' . e($f['message']) . '</div>';
    }
    unset($_SESSION['flash']);
}

/* ---------- CSRF for HTML forms ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): void
{
    $sent = $_POST['csrf'] ?? '';
    $known = $_SESSION['csrf'] ?? '';
    // An empty token never counts, even if the session has none yet.
    if (!is_string($sent) || $sent === '' || $known === '' || !hash_equals($known, $sent)) {
        http_response_code(419);
        exit('Session expired. Go back, refresh the page and try again.');
    }
}

/* ---------- JSON API helpers ---------- */
function json_out($data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function json_error(string $message, int $status = 400): void
{
    json_out(['ok' => false, 'error' => $message], $status);
}

function api_method(string ...$allowed): string
{
    $m = $_SERVER['REQUEST_METHOD'];
    if (!in_array($m, $allowed, true)) {
        header('Allow: ' . implode(', ', $allowed));
        json_error('Method not allowed.', 405);
    }
    return $m;
}

/**
 * Body of a POST request. JSON only, which also blocks cross-site form posts
 * (browsers cannot send application/json cross-origin without a preflight).
 */
function read_json(): array
{
    $type = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($type, 'application/json') !== 0) {
        json_error('Send the request as application/json.', 415);
    }
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        json_error('Invalid JSON body.', 400);
    }
    return $data;
}
