<?php
require 'config.php'; require 'functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $conn->prepare('SELECT id,username,password,account_type FROM users WHERE username=?');
    $stmt->bind_param('s', $username); $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id']; $_SESSION['username'] = $user['username']; $_SESSION['account_type'] = $user['account_type'];
        header('Location: '.($user['account_type'] === 'admin' ? 'dashboard.php' : 'index.php')); exit;
    }
    $error = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
}
page_header('تسجيل الدخول');
if ($error) echo '<div class="alert">'.e($error).'</div>';
?>
<form method="post" class="form">
<label>اسم المستخدم</label><input name="username" required>
<label>كلمة المرور</label><input type="password" name="password" required>
<button>دخول</button>
</form>
<?php page_footer(); ?>
