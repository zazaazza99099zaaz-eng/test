<?php
require 'config.php'; require 'functions.php';
page_header('واجهة عرض منتجات المحل');
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
echo '<section class="grid">';
while ($p = $result->fetch_assoc()) {
    echo '<article class="card">';
    if ($p['image']) echo '<img src="uploads/'.e($p['image']).'" alt="'.e($p['name']).'">';
    else echo '<div class="no-image">لا توجد صورة</div>';
    echo '<h2>'.e($p['name']).'</h2><p>السعر: '.e($p['price']).'</p><p>كوبون الخصم: '.e($p['discount_coupon']).'</p><p>المبلغ المتبقي: '.e($p['remaining_amount']).'</p></article>';
}
if ($result->num_rows === 0) echo '<p>لا توجد منتجات حالياً.</p>';
echo '</section>';
page_footer();
