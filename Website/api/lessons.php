<?php
/** GET -> every lesson with its items (public, no login needed). */
require __DIR__ . '/../includes/bootstrap.php';
api_method('GET');
json_out(['ok' => true, 'lessons' => get_lessons()]);
