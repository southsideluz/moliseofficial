<?php
require_once __DIR__ . '/auth.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode(['loggedIn' => current_user() !== null, 'username' => current_user()], JSON_UNESCAPED_SLASHES);
