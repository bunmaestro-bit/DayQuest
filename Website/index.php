<?php
/**
 * Front controller:  index.php?page=home | login | register | logout |
 *                    dashboard | lessons | lesson | activities | play | learners | progress | save
 */
require __DIR__ . '/includes/bootstrap.php';

$public    = ['home', 'login', 'register', 'logout', 'save'];   // save checks the login itself
$protected = ['dashboard', 'lessons', 'lesson', 'activities', 'play', 'learners', 'progress'];

$page = $_GET['page'] ?? 'home';
if (!is_string($page) || !in_array($page, array_merge($public, $protected), true)) {
    http_response_code(404);
    $page = '404';
} elseif (in_array($page, $protected, true)) {
    $user = require_login();
}

require __DIR__ . '/pages/' . $page . '.php';
