<?php
require_once __DIR__ . '/auth.php';
$pageTitle = $pageTitle ?? 'Dashboard';
$flashMessage = get_flash();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <script defer src="<?= BASE_URL ?>/assets/js/app.js"></script>
</head>
<body>
<div class="app-shell">
  <aside class="sidebar">
    <a class="brand" href="<?= BASE_URL ?>/dashboard.php"><span class="brand-mark">C</span><span>CampusHub</span></a>
    <div class="nav-label">WORKSPACE</div>
    <nav>
      <a href="<?= BASE_URL ?>/dashboard.php">▦ <span>Dashboard</span></a>
      <a href="<?= BASE_URL ?>/students/index.php">♙ <span>Students</span></a>
      <a href="<?= BASE_URL ?>/courses/index.php">▤ <span>Courses</span></a>
      <a href="<?= BASE_URL ?>/enrollments/index.php">⇄ <span>Enrollments</span></a>
      <a href="<?= BASE_URL ?>/grades/index.php">✓ <span>Grades</span></a>
    </nav>
    <div class="sidebar-bottom">
      <div class="user-mini"><div class="avatar"><?= e(strtoupper(substr(current_user()['name'] ?? 'U',0,1))) ?></div><div><strong><?= e(current_user()['name'] ?? 'User') ?></strong><small><?= e(ucfirst(current_user()['role'] ?? '')) ?></small></div></div>
      <a class="logout-link" href="<?= BASE_URL ?>/logout.php">↪ Sign out</a>
    </div>
  </aside>
  <main class="main-content">
    <header class="topbar"><div><span class="eyebrow">STUDENT MANAGEMENT</span><h1><?= e($pageTitle) ?></h1></div><div class="topbar-user"><?= e(current_user()['name'] ?? '') ?></div></header>
    <?php if ($flashMessage): ?>
      <div class="alert alert-<?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div>
    <?php endif; ?>
