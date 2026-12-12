<?php
require_once __DIR__ . '/../includes/auth.php'; require_login();
$pageTitle='Students';
$q=trim($_GET['q']??'');
$sql='SELECT * FROM students'; $params=[];
if($q!==''){ $sql.=' WHERE student_no LIKE ? OR first_name LIKE ? OR last_name LIKE ? OR email LIKE ?'; $like="%$q%"; $params=[$like,$like,$like,$like]; }
$sql.=' ORDER BY id DESC';
$stmt=$pdo->prepare($sql);$stmt->execute($params);$rows=$stmt->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<section class="panel"><div class="panel-heading"><div><h2>Student directory</h2><p>View, search, update, and remove student records.</p></div><a class="btn btn-primary" href="<?= BASE_URL ?>/students/create.php">+ Add student</a></div>
<form class="search-form" method="get"><input name="q" value="<?= e($q) ?>" placeholder="Search by student ID, name, or email"><button class="btn btn-secondary">Search</button><?php if($q): ?><a class="btn btn-ghost" href="index.php">Clear</a><?php endif; ?></form>
<div class="table-wrap"><table><thead><tr><th>Student ID</th><th>Student name</th><th>Email</th><th>Department</th><th>Year</th><th>Actions</th></tr></thead><tbody>
<?php foreach($rows as $s): ?><tr><td><span class="id-pill"><?= e($s['student_no']) ?></span></td><td><strong><?= e($s['first_name'].' '.$s['last_name']) ?></strong></td><td><?= e($s['email']) ?></td><td><?= e($s['department']?:'—') ?></td><td><?= e($s['year_level']?:'—') ?></td><td class="actions"><a href="edit.php?id=<?= (int)$s['id'] ?>">Edit</a><form method="post" action="delete.php" class="inline-form" data-confirm="Delete this student and related enrollment/grade records?"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>"><button class="link-danger">Delete</button></form></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="6" class="empty-state">No matching student records found.</td></tr><?php endif; ?>
</tbody></table></div><div class="table-foot"><?= count($rows) ?> student record(s)</div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
