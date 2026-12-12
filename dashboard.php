<?php
require_once __DIR__ . '/includes/auth.php';
require_login();
$pageTitle = 'Dashboard';
$students = (int)$pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$courses = (int)$pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn();
$enrollments = (int)$pdo->query('SELECT COUNT(*) FROM enrollments')->fetchColumn();
$grades = (int)$pdo->query('SELECT COUNT(*) FROM grades')->fetchColumn();
$recent = $pdo->query('SELECT id,student_no,first_name,last_name,email,created_at FROM students ORDER BY id DESC LIMIT 5')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="welcome-panel"><div><span class="eyebrow light">CAMPUS OVERVIEW</span><h2>Welcome, <?= e(current_user()['name']) ?> 👋</h2><p>Here is what is happening in your student management system.</p></div><div class="welcome-decoration">CH</div></section>
<div class="stats-grid">
  <article class="stat-card"><div class="stat-icon purple">♙</div><span>Total students</span><strong><?= $students ?></strong><small>Registered students</small></article>
  <article class="stat-card"><div class="stat-icon blue">▤</div><span>Total courses</span><strong><?= $courses ?></strong><small>Available courses</small></article>
  <article class="stat-card"><div class="stat-icon orange">⇄</div><span>Enrollments</span><strong><?= $enrollments ?></strong><small>Course registrations</small></article>
  <article class="stat-card"><div class="stat-icon green">✓</div><span>Grades recorded</span><strong><?= $grades ?></strong><small>Assessment records</small></article>
</div>
<section class="panel"><div class="panel-heading"><div><h2>Recently added students</h2><p>Latest student records in the system</p></div><a class="btn btn-primary" href="<?= BASE_URL ?>/students/create.php">+ Add student</a></div>
<div class="table-wrap"><table><thead><tr><th>Student ID</th><th>Name</th><th>Email</th><th>Added</th></tr></thead><tbody>
<?php foreach($recent as $s): ?><tr><td><span class="id-pill"><?= e($s['student_no']) ?></span></td><td><strong><?= e($s['first_name'].' '.$s['last_name']) ?></strong></td><td><?= e($s['email']) ?></td><td><?= e(date('M j, Y',strtotime($s['created_at']))) ?></td></tr><?php endforeach; ?>
<?php if(!$recent): ?><tr><td colspan="4" class="empty-state">No students yet. Add your first student to get started.</td></tr><?php endif; ?>
</tbody></table></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
