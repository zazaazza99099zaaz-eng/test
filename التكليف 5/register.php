<?php
require 'config.php'; require 'functions.php';
$error = ''; $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? ''); $password = $_POST['password'] ?? '';
    $type = $_POST['account_type'] ?? 'enduser';
    if ($username === '' || strlen($password) < 6 || !in_array($type, ['admin','enduser'], true)) {
        $error = 'أدخل اسم مستخدم، وكلمة مرور من 6 أحرف على الأقل، ونوع حساب صحيح.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users(username,password,account_type) VALUES(?,?,?)');
        $stmt->bind_param('sss', $username, $hash, $type);
        if ($stmt->execute()) $success = 'تم إنشاء الحساب. يمكنك تسجيل الدخول الآن.';
        else $error = 'اسم المستخدم مستخدم مسبقاً.';
    }
}
page_header('إنشاء حساب');
if ($error) echo '<div class="alert">'.e($error).'</div>';
if ($success) echo '<div class="success">'.e($success).'</div>';
?>
<form method="post" class="form">
<label>اسم المستخدم</label><input name="username" required>
<label>كلمة المرور (6 أحرف على الأقل)</label><input type="password" name="password" minlength="6" required>
<label>نوع الحساب</label><select name="account_type"><option value="enduser">enduser</option><option value="admin">admin</option></select>
<p class="hint">ملاحظة: في الاستخدام الفعلي يجب أن يكون إنشاء حساب admin متاحاً للمدير فقط. هذا الاختيار موجود هنا لمطابقة نموذج التكليف.</p>
<button>حفظ</button>
</form>
<?php page_footer(); ?>
