<?php
require_once __DIR__ . '/config/config.php';
$count = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$message = '';
if ($count > 0) {
    $message = 'Setup is already complete. For security, delete setup.php from your project folder.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $message = 'Enter a name, valid email, and password with at least 8 characters.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');
        $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),'admin']);
        $message = 'Administrator created. Delete setup.php now, then sign in.';
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Initial setup | CampusHub</title><link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css"></head><body class="auth-page"><div class="auth-card"><a class="brand auth-brand"><span class="brand-mark">C</span><span>CampusHub</span></a><div class="auth-heading"><span class="eyebrow">ONE-TIME INSTALLATION</span><h1>Create administrator</h1><p>Create the first account for your system.</p></div><?php if($message): ?><div class="alert alert-info"><?= e($message) ?></div><?php endif; ?><?php if($count===0): ?><form method="post" class="form-stack"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Full name<input name="name" required></label><label>Email<input type="email" name="email" required></label><label>Password (minimum 8 characters)<input type="password" name="password" minlength="8" required></label><button class="btn btn-primary btn-full">Create administrator</button></form><?php endif; ?><p class="auth-note"><a href="<?= BASE_URL ?>/login.php">Go to sign in</a></p></div></body></html>
