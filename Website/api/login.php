<?php
/** POST {email, password} -> starts a session (send the cookie on later calls). */
require __DIR__ . '/../includes/bootstrap.php';
api_method('POST');
$in = read_json();

if (($wait = login_lockout_seconds()) > 0) {
    header('Retry-After: ' . $wait);
    json_error("Too many failed attempts. Try again in $wait seconds.", 429);
}
$user = login_user((string) ($in['email'] ?? ''), (string) ($in['password'] ?? ''));
if (!$user) {
    login_failed();
    json_error('Account not found or incorrect password.', 401);
}
login_succeeded();
json_out(['ok' => true, 'user' => $user, 'greeting' => 'Good Day, ' . teacher_name($user) . '!']);
