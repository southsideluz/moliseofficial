<?php
// Shared authentication helpers. User data is stored in users.json; passwords are hashed.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'samesite' => 'Lax']);
    session_start();
}
define('USERS_FILE', __DIR__ . '/users.json');
define('REMEMBER_COOKIE', 'molise_remember');

function load_users(): array {
    if (!is_file(USERS_FILE)) return [];
    $data = json_decode((string)file_get_contents(USERS_FILE), true);
    return is_array($data) ? $data : [];
}
function username_exists(array $users, string $username): bool {
    foreach ($users as $user) {
        if (isset($user['username']) && strcasecmp((string)$user['username'], $username) === 0) {
            return true;
        }
    }
    return false;
}
function save_users(array $users): bool {
    return file_put_contents(USERS_FILE, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX) !== false;
}
function current_user(): ?string {
    if (!empty($_SESSION['username'])) return (string)$_SESSION['username'];
    $token = $_COOKIE[REMEMBER_COOKIE] ?? '';
    if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/', $token)) return null;
    foreach (load_users() as $user) {
        if (!empty($user['remember_token']) && hash_equals($user['remember_token'], hash('sha256', $token))) {
            session_regenerate_id(true);
            $_SESSION['username'] = $user['username'];
            return $user['username'];
        }
    }
    return null;
}
function sign_in_user(array &$users, int $index): void {
    session_regenerate_id(true);
    $_SESSION['username'] = $users[$index]['username'];
    $token = bin2hex(random_bytes(32));
    $users[$index]['remember_token'] = hash('sha256', $token);
    save_users($users);
    setcookie(REMEMBER_COOKIE, $token, [
        'expires' => time() + 60 * 60 * 24 * 30,
        'path' => '/',
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax'
    ]);
}
function escape_html(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect_to(string $path): never { header('Location: ' . $path); exit; }
