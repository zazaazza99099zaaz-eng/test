<?php
require 'config.php'; require 'functions.php'; require_admin();
$error=''; $success='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $username=trim($_POST['username']??''); $password=$_POST['password']??''; $type=$_POST['account_type']??'enduser';
 if($username==='' || strlen($password)<6 || !in_array($type,['admin','enduser'],true)) $error='أدخل بيانات صحيحة وكلمة مرور لا تقل عن 6 أحرف.';
 else {
  $hash=password_hash($password,PASSWORD_DEFAULT); $st=$conn->prepare('INSERT INTO users(username,password,account_type) VALUES(?,?,?)'); $st->bind_param('sss',$username,$hash,$type);
  if($st->execute()) $success='تم إنشاء المستخدم.'; else $error='اسم المستخدم موجود مسبقاً.';
 }
}
page_header('إدارة المستخدمين');
if($error) echo '<div class="alert">'.e($error).'</div>'; if($success) echo '<div class="success">'.e($success).'</div>';
?>
<form method="post" class="form">
<label>اسم المستخدم</label><input name="username" required>
<label>كلمة السر</label><input type="password" name="password" minlength="6" required>
<label>نوع الحساب</label><select name="account_type"><option value="admin">admin</option><option value="enduser">enduser</option></select>
<button>حفظ</button>
</form>
<table><tr><th>اسم المستخدم</th><th>نوع الحساب</th><th>تاريخ الإنشاء</th></tr>
<?php $r=$conn->query('SELECT username,account_type,created_at FROM users ORDER BY id'); while($u=$r->fetch_assoc()) echo '<tr><td>'.e($u['username']).'</td><td>'.e($u['account_type']).'</td><td>'.e($u['created_at']).'</td></tr>'; ?>
</table>
<?php page_footer(); ?>
