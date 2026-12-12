<?php
require_once __DIR__ . '/../includes/auth.php'; require_login();
$id=(int)($_GET['id']??0); $editing=$id>0;
$student=['student_no'=>'','first_name'=>'','last_name'=>'','email'=>'','phone'=>'','department'=>'','year_level'=>'1','gender'=>'','address'=>''];
if($editing){$st=$pdo->prepare('SELECT * FROM students WHERE id=?');$st->execute([$id]);$student=$st->fetch();if(!$student){flash('danger','Student not found.');redirect('students/index.php');}}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 foreach($student as $key=>$value){$student[$key]=trim((string)($_POST[$key]??''));}
 if($student['student_no']===''||$student['first_name']===''||$student['last_name']===''||!filter_var($student['email'],FILTER_VALIDATE_EMAIL)){
  $error='Student ID, first name, last name, and a valid email are required.';
 } else {
  try {
   if($editing){$sql='UPDATE students SET student_no=?,first_name=?,last_name=?,email=?,phone=?,department=?,year_level=?,gender=?,address=? WHERE id=?';$vals=array_values($student);$vals[]=$id;$pdo->prepare($sql)->execute($vals);}
   else{$sql='INSERT INTO students (student_no,first_name,last_name,email,phone,department,year_level,gender,address) VALUES (?,?,?,?,?,?,?,?,?)';$pdo->prepare($sql)->execute(array_values($student));}
   flash('success',$editing?'Student updated successfully.':'Student added successfully.');redirect('students/index.php');
  }catch(PDOException $ex){$error=$ex->getCode()==='23000'?'Student ID or email already exists.':'Could not save the student record.';}
 }
}
$pageTitle=$editing?'Edit student':'Add student'; require __DIR__ . '/../includes/header.php';
?>
<section class="panel form-panel"><div class="panel-heading"><div><h2><?= e($pageTitle) ?></h2><p>Fields marked * are required.</p></div><a class="btn btn-ghost" href="index.php">← Back</a></div>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="data-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Student ID *<input name="student_no" value="<?= e($student['student_no']) ?>" required></label><label>First name *<input name="first_name" value="<?= e($student['first_name']) ?>" required></label><label>Last name *<input name="last_name" value="<?= e($student['last_name']) ?>" required></label><label>Email address *<input type="email" name="email" value="<?= e($student['email']) ?>" required></label><label>Phone<input name="phone" value="<?= e($student['phone']) ?>"></label><label>Department<input name="department" value="<?= e($student['department']) ?>"></label><label>Year level<select name="year_level"><?php foreach(['1','2','3','4','5','6'] as $y): ?><option value="<?= $y ?>" <?= (string)$student['year_level']===$y?'selected':'' ?>>Year <?= $y ?></option><?php endforeach; ?></select></label><label>Gender<select name="gender"><option value="">Select</option><?php foreach(['Female','Male','Other'] as $g): ?><option <?= $student['gender']===$g?'selected':'' ?>><?= $g ?></option><?php endforeach; ?></select></label><label class="full-field">Address<textarea name="address" rows="3"><?= e($student['address']) ?></textarea></label><div class="form-actions full-field"><button class="btn btn-primary"><?= $editing?'Save changes':'Create student' ?></button><a class="btn btn-ghost" href="index.php">Cancel</a></div></form></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
