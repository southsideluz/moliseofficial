<?php
require_once __DIR__ . '/auth.php';
if (current_user() !== null) redirect_to('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $users = load_users();
    $found = false;
    foreach ($users as $i => $user) {
        if (isset($user['username'], $user['password_hash']) && strcasecmp($user['username'], $username) === 0 && password_verify($password, $user['password_hash'])) {
            sign_in_user($users, $i);
            redirect_to('index.php');
        }
    }
    $error = 'Incorrect account name or password.';
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Sign in | Molise Campgrounds</title><link rel="stylesheet" href="style.min.css"><link rel="stylesheet" href="brand-theme.css"><style>
.auth-wrap{min-height:100vh;display:grid;place-items:center;padding:32px 16px;background:#f6f3ee}.auth-card{width:min(100%,440px);background:#fff;padding:36px;border-radius:16px;box-shadow:0 12px 40px #0001}.auth-card h1{margin:0 0 8px}.auth-card p{color:#666}.auth-card label{display:block;margin:18px 0 6px}.auth-card input{box-sizing:border-box;width:100%;padding:12px;border:1px solid #ccc;border-radius:8px;font:inherit}.auth-card button{width:100%;margin-top:22px;padding:13px;border:0;border-radius:8px;background:#e76f51;color:#fff;font:inherit;font-weight:700;cursor:pointer}.auth-error{background:#fff0ee;color:#9c2e1b;padding:12px;border-radius:8px}.auth-back{display:inline-block;margin-top:18px;color:#a64d37}
</style><script src="shared-site.js" defer></script></head><body><main class="auth-wrap"><section class="auth-card"><h1>Welcome back</h1><p>Sign in to your camping account.</p>
<?php if ($error !== ''): ?><p class="auth-error"><?= escape_html($error) ?></p><?php endif; ?>
<form method="post" action="signin.php" autocomplete="on"><label for="username">Account name</label><input id="username" name="username" required maxlength="24" autocomplete="username"><label for="password">Password</label><input id="password" type="password" name="password" required autocomplete="current-password"><button type="submit">Sign In</button></form><p>Don't have an account? <a href="login.php">Sign up</a></p><a class="auth-back" href="index.php">← Back to home</a></section></main></body></html>
