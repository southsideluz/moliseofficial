<?php
require_once __DIR__ . '/auth.php';
$token = $_COOKIE[REMEMBER_COOKIE] ?? '';
if (is_string($token) && preg_match('/^[a-f0-9]{64}$/', $token)) {
    $users = load_users();
    foreach ($users as &$user) {
        if (!empty($user['remember_token']) && hash_equals($user['remember_token'], hash('sha256', $token))) $user['remember_token'] = null;
    }
    unset($user);
    save_users($users);
}
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', ['expires'=>time()-42000,'path'=>$p['path'],'domain'=>$p['domain'],'secure'=>$p['secure'],'httponly'=>$p['httponly'],'samesite'=>'Lax']);
}
setcookie(REMEMBER_COOKIE, '', ['expires'=>time()-3600,'path'=>'/','httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off','samesite'=>'Lax']);
session_destroy();
header('Location: index.php');
exit;
