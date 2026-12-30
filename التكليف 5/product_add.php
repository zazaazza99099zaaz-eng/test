<?php
require 'config.php'; require 'functions.php'; require_admin();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = trim($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0); $coupon = (float)($_POST['discount_coupon'] ?? 0); $remaining = (float)($_POST['remaining_amount'] ?? 0);
        if ($name === '' || $price < 0 || $coupon < 0 || $remaining < 0) throw new RuntimeException('تحقق من اسم المنتج والقيم الرقمية.');
        $image = upload_product_image('image');
        $stmt = $conn->prepare('INSERT INTO products(name,price,discount_coupon,remaining_amount,image) VALUES(?,?,?,?,?)');
        $stmt->bind_param('sddds', $name, $price, $coupon, $remaining, $image); $stmt->execute();
        header('Location: products.php'); exit;
    } catch (Throwable $ex) { $error = $ex->getMessage(); }
}
page_header('واجهة إضافة منتج');
if ($error) echo '<div class="alert">'.e($error).'</div>';
?>
<form method="post" enctype="multipart/form-data" class="form">
<label>اسم المنتج</label><input name="name" required>
<label>سعر المنتج</label><input type="number" name="price" min="0" step="0.01" required>
<label>كوبون الخصم</label><input type="number" name="discount_coupon" min="0" step="0.01" value="0">
<label>المبلغ المتبقي</label><input type="number" name="remaining_amount" min="0" step="0.01" value="0">
<label>صورة المنتج</label><input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
<button>حفظ</button>
</form>
<?php page_footer(); ?>
