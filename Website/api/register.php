<?php
/** POST {full_name?, email, password, confirm} */
require __DIR__ . '/../includes/bootstrap.php';
api_method('POST');
$in = read_json();
$r = register_user((string) ($in['full_name'] ?? ''), (string) ($in['email'] ?? ''),
                   (string) ($in['password'] ?? ''), (string) ($in['confirm'] ?? $in['password'] ?? ''));
$r['ok'] ? json_out(['ok' => true, 'id' => $r['id']], 201) : json_error($r['error'], 422);
