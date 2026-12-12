<?php
require_once __DIR__ . '/../includes/auth.php'; require_role(['admin']);
if($_SERVER['REQUEST_METHOD']!=='POST'){redirect('students/index.php');}
verify_csrf();$id=(int)($_POST['id']??0);
$pdo->prepare('DELETE FROM students WHERE id=?')->execute([$id]);
flash('success','Student and related records deleted.');redirect('students/index.php');
