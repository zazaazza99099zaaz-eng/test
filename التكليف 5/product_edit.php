<?php
require 'config.php'; require 'functions.php'; require_admin();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt=$conn->prepare('SELECT * FROM products WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute(); $product=$stmt->get_result()->fetch_assoc();
if (!$product) exit('المنتج غير موجود.');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 try {
  $name=trim($_POST['name']??''); $price=(float)($_POST['price']??0); $coupon=(float)($_POST['discount_coupon']??0); $remaining=(float)($_POST['remaining_amount']??0);
  if ($name==='' || min($price,$coupon,$remaining)<0) throw new RuntimeException('تحقق من البيانات.');
  $image=upload_product_image('image',$product['image']);
  $up=$conn->prepare('UPDATE products SET name=?,price=?,discount_coupon=?,remaining_amount=?,image=? WHERE id=?');
  $up->bind_param('sdddsi',$name,$price,$coupon,$remaining,$image,$id); $up->execute();
  header('Location: products.php'); exit;
 } catch(Throwable $ex) {$error=$ex->getMessage();}
}
page_header('واجهة تعديل المنتجات');
if($error) echo '<div class="alert">'.e($error).'</div>';
?>
<form method="post" enctype="multipart/form-data" class="form">
<input type="hidden" name="id" value="<?= (int)$id ?>">
<label>اسم المنتج</label><input name="name" value="<?= e($product['name']) ?>" required>
<label>سعر المنتج</label><input type="number" name="price" min="0" step="0.01" value="<?= e($product['price']) ?>" required>
<label>كوبون الخصم</label><input type="number" name="discount_coupon" min="0" step="0.01" value="<?= e($product['discount_coupon']) ?>">
<label>المبلغ المتبقي</label><input type="number" name="remaining_amount" min="0" step="0.01" value="<?= e($product['remaining_amount']) ?>">
<label>صورة جديدة (اختياري)</label><input type="file" name="image" accept="image/*">
<button>تحديث</button>
</form>
<?php page_footer(); ?>
