<?php
require_once __DIR__ . '/config/config.php';
if (!empty($_SESSION['user'])) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        unset($user['password']);
        $_SESSION['user'] = $user;
        redirect('dashboard.php');
    }
    $error = 'Incorrect email or password.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Sign in | CampusHub</title><link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css"></head>
<body class="auth-page"><div class="auth-card"><a class="brand auth-brand" href="<?= BASE_URL ?>/"><span class="brand-mark">C</span><span>CampusHub</span></a><div class="auth-heading"><span class="eyebrow">WELCOME BACK</span><h1>Sign in to your account</h1><p>Manage your campus records in one place.</p></div>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if ($msg = get_flash()): ?><div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div><?php endif; ?>
<form method="post" class="form-stack"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Email address<input type="email" name="email" required autocomplete="username" placeholder="admin@example.com"></label><label>Password<input type="password" name="password" required autocomplete="current-password" placeholder="Your password"></label><button class="btn btn-primary btn-full">Sign in</button></form><p class="auth-note">First time? Open <a href="<?= BASE_URL ?>/setup.php">the one-time setup page</a> to create an administrator.</p></div></body></html>
