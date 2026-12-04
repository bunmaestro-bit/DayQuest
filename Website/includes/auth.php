<?php
/** Teacher accounts: register, login, session guards. */

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

/**
 * Is the logged-in account still in the database? (It is not after the database
 * has been re-imported while a browser session was still open.) Refreshes the
 * name and email kept in the session.
 */
function session_user_exists(array $user): bool
{
    static $cache = [];
    $id = (int) ($user['id'] ?? 0);
    if (!isset($cache[$id])) {
        $stmt = db()->prepare('SELECT id, full_name, email FROM users WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row) {
            $_SESSION['user'] = $row;
        }
        $cache[$id] = (bool) $row;
    }
    return $cache[$id];
}

function require_login(): array
{
    $user = current_user();
    if (!$user) {
        flash('error', 'Please log in first.');
        redirect(page_url('login'));
    }
    if (!session_user_exists($user)) {
        logout_user();
        flash('error', 'Your session is out of date (the account no longer exists). Please log in again.');
        redirect(page_url('login'));
    }
    return current_user();
}

function api_require_login(): array
{
    $user = current_user();
    if (!$user) {
        json_error('Not logged in.', 401);
    }
    if (!session_user_exists($user)) {
        logout_user();
        json_error('Session out of date. Please log in again.', 401);
    }
    return current_user();
}

/** "Teacher Jo" style name used in the dashboard greeting. */
function teacher_name(array $user): string
{
    $name = trim((string) ($user['full_name'] ?? ''));
    if ($name === '') {
        $name = ucfirst(strstr($user['email'], '@', true) ?: 'there');
    }
    $first = strtok($name, ' ');
    return strcasecmp($first, 'Teacher') === 0 ? $name : 'Teacher ' . $first;
}

/** @return array{ok:bool,error?:string,id?:int} */
function register_user(string $fullName, string $email, string $password, string $confirm): array
{
    $email = trim($email);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        return ['ok' => false, 'error' => 'Please enter a valid email address.'];
    }
    if (mb_strlen(trim($fullName)) > 100) {
        return ['ok' => false, 'error' => 'Full name can have at most 100 characters.'];
    }
    if (strlen($password) < 6) {
        return ['ok' => false, 'error' => 'Password must be at least 6 characters.'];
    }
    if (strlen($password) > 72) {   // bcrypt ignores anything past 72 bytes
        return ['ok' => false, 'error' => 'Password can have at most 72 characters.'];
    }
    if ($password !== $confirm) {
        return ['ok' => false, 'error' => 'Passwords do not match.'];
    }
    $exists = db()->prepare('SELECT 1 FROM users WHERE email = ?');
    $exists->execute([$email]);
    if ($exists->fetchColumn()) {
        return ['ok' => false, 'error' => 'That email is already registered.'];
    }
    $stmt = db()->prepare('INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)');
    $stmt->execute([
        trim($fullName) !== '' ? trim($fullName) : null,
        $email,
        password_hash($password, PASSWORD_DEFAULT),
    ]);
    return ['ok' => true, 'id' => (int) db()->lastInsertId()];
}

function login_user(string $email, string $password): ?array
{
    $stmt = db()->prepare('SELECT id, full_name, email, password_hash FROM users WHERE email = ?');
    $stmt->execute([trim($email)]);
    $row = $stmt->fetch();
    if (!$row || !password_verify($password, $row['password_hash'])) {
        return null;
    }
    session_regenerate_id(true);
    unset($row['password_hash']);
    $_SESSION['user'] = $row;
    return $row;
}

function logout_user(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
}

/* ---------- login throttling (stops password guessing from one browser) ---------- */
const LOGIN_MAX_FAILS = 5;
const LOGIN_LOCK_SECONDS = 60;

/** Seconds the visitor still has to wait, or 0 when logging in is allowed. */
function login_lockout_seconds(): int
{
    $until = (int) ($_SESSION['login_lock_until'] ?? 0);
    return max(0, $until - time());
}

function login_failed(): void
{
    $_SESSION['login_fails'] = (int) ($_SESSION['login_fails'] ?? 0) + 1;
    if ($_SESSION['login_fails'] >= LOGIN_MAX_FAILS) {
        $_SESSION['login_lock_until'] = time() + LOGIN_LOCK_SECONDS;
        $_SESSION['login_fails'] = 0;
    }
}

function login_succeeded(): void
{
    unset($_SESSION['login_fails'], $_SESSION['login_lock_until']);
}
