<?php
require 'config.php'; require 'functions.php'; require_admin();
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare('SELECT image FROM products WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute(); $old = $stmt->get_result()->fetch_assoc();
    $del = $conn->prepare('DELETE FROM products WHERE id=?'); $del->bind_param('i',$id); $del->execute();
    if ($old && $old['image'] && is_file(__DIR__.'/uploads/'.basename($old['image']))) @unlink(__DIR__.'/uploads/'.basename($old['image']));
    header('Location: products.php'); exit;
}
page_header('واجهة المنتجات - الإدارة');
echo '<p><a class="button" href="product_add.php">إضافة منتج</a></p><table><tr><th>الصورة</th><th>اسم المنتج</th><th>السعر</th><th>كوبون الخصم</th><th>المبلغ المتبقي</th><th>العمليات</th></tr>';
$r = $conn->query('SELECT * FROM products ORDER BY id DESC');
while ($p=$r->fetch_assoc()) {
 echo '<tr><td>'.($p['image']?'<img class="thumb" src="uploads/'.e($p['image']).'">':'-').'</td><td>'.e($p['name']).'</td><td>'.e($p['price']).'</td><td>'.e($p['discount_coupon']).'</td><td>'.e($p['remaining_amount']).'</td><td><a href="product_edit.php?id='.(int)$p['id'].'">تعديل</a> | <a onclick="return confirm(\'هل تريد الحذف؟\')" href="products.php?delete='.(int)$p['id'].'">حذف</a></td></tr>';
}
echo '</table>'; page_footer();
