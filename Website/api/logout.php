<?php
/** POST -> ends the session. */
require __DIR__ . '/../includes/bootstrap.php';
api_method('POST');
logout_user();
json_out(['ok' => true]);
