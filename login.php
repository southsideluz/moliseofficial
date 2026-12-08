<?php
require_once __DIR__ . '/auth.php';
if (current_user() !== null) redirect_to('index.php');
$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');
    if (!preg_match('/^[A-Za-z0-9_. -]{3,24}$/', $username)) $error = 'Choose a username of 3–24 characters (letters, numbers, spaces, . _ or -).';
    elseif (strlen($password) < 8) $error = 'Your password must be at least 8 characters.';
    elseif ($password !== $confirm) $error = 'The passwords do not match.';
    else {
        $users = load_users();
        if (username_exists($users, $username)) $error = 'That username is already taken.';
        if ($error === '') {
            $users[] = ['username' => $username, 'password_hash' => password_hash($password, PASSWORD_DEFAULT), 'remember_token' => null];
            if (save_users($users)) {
                $idx = count($users) - 1;
                sign_in_user($users, $idx);
                redirect_to('index.php');
            }
            $error = 'Could not save the account. Check that this folder is writable.';
        }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Sign up | Molise Campgrounds</title><link rel="stylesheet" href="style.min.css"><link rel="stylesheet" href="brand-theme.css"><style>
.auth-wrap{min-height:100vh;display:grid;place-items:center;padding:32px 16px;background:#f6f3ee}.auth-card{width:min(100%,440px);background:#fff;padding:36px;border-radius:16px;box-shadow:0 12px 40px #0001}.auth-card h1{margin:0 0 8px}.auth-card p{color:#666}.auth-card label{display:block;margin:18px 0 6px}.auth-card input{box-sizing:border-box;width:100%;padding:12px;border:1px solid #ccc;border-radius:8px;font:inherit}.auth-card button{width:100%;margin-top:22px;padding:13px;border:0;border-radius:8px;background:#e76f51;color:#fff;font:inherit;font-weight:700;cursor:pointer}.auth-error{background:#fff0ee;color:#9c2e1b;padding:12px;border-radius:8px}.auth-back{display:inline-block;margin-top:18px;color:#a64d37}
</style><script src="shared-site.js" defer></script></head><body><main class="auth-wrap"><section class="auth-card"><h1>Create your account</h1><p>Sign up to start planning your next camping trip.</p>
<?php if ($error !== ''): ?><p class="auth-error"><?= escape_html($error) ?></p><?php endif; ?>
<form method="post" action="login.php" autocomplete="on"><label for="username">Account name</label><input id="username" name="username" value="<?= escape_html($username) ?>" required minlength="3" maxlength="24" autocomplete="username"><label for="password">Password (at least 8 characters)</label><input id="password" type="password" name="password" required minlength="8" autocomplete="new-password"><label for="confirm_password">Confirm password</label><input id="confirm_password" type="password" name="confirm_password" required minlength="8" autocomplete="new-password"><button type="submit">Sign up</button></form><p>Already have an account? <a href="signin.php">Sign in</a></p><a class="auth-back" href="index.php">← Back to home</a></section></main></body></html>
