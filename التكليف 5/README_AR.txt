مشروع التكليف الخامس - تطوير ويب PHP

المتطلبات:
- XAMPP (Apache + MySQL) أو بيئة PHP وMySQL.
- PHP 7.4 أو أحدث، ويفضل PHP 8.x.
- تفعيل امتداد mysqli وfileinfo.

طريقة التشغيل:
1) فك ضغط المجلد داخل:
   C:\xampp\htdocs\php_store_assignment5
2) شغّل Apache وMySQL من XAMPP.
3) افتح phpMyAdmin من المتصفح.
4) اختر Import واستورد الملف database.sql.
5) افتح:
   http://localhost/php_store_assignment5/setup_admin.php
   لإنشاء حساب المدير التجريبي.
6) احذف setup_admin.php بعد إنشاء المدير لأسباب أمنية.
7) افتح:
   http://localhost/php_store_assignment5/

بيانات المدير:
اسم المستخدم: admin
كلمة المرور: password

صفحات المشروع:
- index.php: عرض منتجات المحل للمستخدم العادي.
- login.php: تسجيل الدخول وتوجيه المدير إلى لوحة التحكم والمستخدم العادي إلى المنتجات.
- register.php: إنشاء حساب.
- dashboard.php: لوحة التحكم.
- product_add.php: إضافة منتج.
- products.php: عرض وإدارة المنتجات (تعديل/حذف).
- product_edit.php: تعديل منتج.
- users.php: إنشاء حسابات وإدارة عرض المستخدمين.
- logout.php: تسجيل الخروج.

الجداول:
users: بيانات الحسابات ونوع الحساب admin أو enduser.
products: اسم المنتج والسعر وكوبون الخصم والمبلغ المتبقي واسم ملف الصورة.

ملاحظات:
- يتم تخزين الصور داخل مجلد uploads، بينما يخزن الجدول اسم ملف الصورة فقط.
- كلمات المرور تخزن باستخدام password_hash ولا تحفظ كنص صريح.
- تأكد أن مجلد uploads قابل للكتابة من Apache.
- هذا تنفيذ تعليمي مطابق لعناصر التكليف، ويحتاج إلى تقييد إنشاء حساب admin في register.php قبل نشره على الإنترنت.
