<?php
require 'config.php'; require 'functions.php'; require_admin();
page_header('لوحة التحكم');
?>
<div class="actions">
<a class="button" href="product_add.php">انقر لإضافة منتج</a>
<a class="button" href="users.php">انقر لإدارة المستخدمين</a>
<a class="button" href="index.php">انقر لعرض المنتجات</a>
</div>
<?php page_footer(); ?>
