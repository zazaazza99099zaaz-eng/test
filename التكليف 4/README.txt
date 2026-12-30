مشروع PHP لإضافة بيانات المستخدم واسترجاعها وعرضها

المتطلبات:
- تشغيل Apache و MySQL من XAMPP.
- وجود قاعدة البيانات assignment_four.
- وجود الجدول employees بالحقول:
  id INT(11) AUTO_INCREMENT PRIMARY KEY
  image_user VARCHAR(200)
  name_user VARCHAR(100)
  age INT(11)
  created_at INT(11)

طريقة التشغيل:
1. فك ضغط employees_project.zip.
2. انسخ مجلد employees_project إلى:
   C:\xampp\htdocs\
3. تأكد أن مجلد uploads موجود داخل employees_project.
4. شغّل Apache و MySQL من XAMPP.
5. افتح المتصفح على:
   http://localhost/employees_project/

ملاحظات:
- لا يتم تخزين مسار صورة من جهاز المستخدم؛ المتصفح يرفع الصورة إلى مجلد uploads،
  ثم يُخزن اسم ملف الصورة في image_user.
- created_at من النوع INT في جدولك؛ لذلك يحول البرنامج التاريخ إلى Unix timestamp
  عند الحفظ، ثم يعرضه بصيغة YYYY-MM-DD.
- إذا كان اسم المستخدم في MySQL مختلفًا عن root أو كانت هناك كلمة مرور،
  عدّل بيانات الاتصال في db.php.
