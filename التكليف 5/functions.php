<?php
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function require_login() {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php'); exit;
    }
}
function require_admin() {
    require_login();
    if (($_SESSION['account_type'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('ليس لديك صلاحية للوصول إلى هذه الصفحة');
    }
}
function upload_product_image($field, $oldImage = null) {
    if (empty($_FILES[$field]['name'])) return $oldImage;
    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('حدث خطأ أثناء رفع الصورة.');
    }
    if ($_FILES[$field]['size'] > 3 * 1024 * 1024) {
        throw new RuntimeException('حجم الصورة يجب ألا يتجاوز 3MB.');
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES[$field]['tmp_name']);
    $allowed = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/gif'=>'gif', 'image/webp'=>'webp'];
    if (!isset($allowed[$mime])) throw new RuntimeException('نوع الصورة غير مسموح. استخدم JPG أو PNG أو GIF أو WEBP.');
    $name = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], __DIR__ . '/uploads/' . $name)) {
        throw new RuntimeException('تعذر حفظ الصورة.');
    }
    if ($oldImage && is_file(__DIR__ . '/uploads/' . basename($oldImage))) {
        @unlink(__DIR__ . '/uploads/' . basename($oldImage));
    }
    return $name;
}
function page_header($title) {
    echo '<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'.e($title).'</title><link rel="stylesheet" href="assets/style.css"></head><body><header><a href="index.php">متجر المنتجات</a><nav>';
    if (!empty($_SESSION['user_id'])) {
        echo '<span>مرحباً '.e($_SESSION['username']).'</span> ';
        if (($_SESSION['account_type'] ?? '') === 'admin') echo '<a href="dashboard.php">لوحة التحكم</a> ';
        echo '<a href="logout.php">تسجيل خروج</a>';
    } else echo '<a href="login.php">تسجيل الدخول</a> <a href="register.php">إنشاء حساب</a>';
    echo '</nav></header><main><h1>'.e($title).'</h1>';
}
function page_footer() { echo '</main><footer>مشروع تطوير ويب PHP - التكليف الخامس</footer></body></html>'; }
