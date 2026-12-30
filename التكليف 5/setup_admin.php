<?php
require 'config.php';
$username = 'admin';
$password = password_hash('password', PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users(username,password,account_type) VALUES(?,?,'admin') ON DUPLICATE KEY UPDATE password=VALUES(password), account_type='admin'");
$stmt->bind_param('ss', $username, $password);
$stmt->execute();
echo 'تم إنشاء المدير. اسم المستخدم: admin | كلمة المرور: password. احذف ملف setup_admin.php بعد الاستخدام.';
