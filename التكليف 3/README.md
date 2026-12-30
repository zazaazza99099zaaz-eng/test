# Browser Storage with jQuery — التكليف الثالث

مشروع يعيد تنفيذ تطبيقات التخزين الموجودة في ملف التكليف المرفق باستخدام مكتبة **jQuery** للتعامل مع عناصر HTML والأحداث.

## التطبيقات
1. **Local Storage:** إضافة المهام وعرضها وحذف مهمة أو حذف جميع المهام.
2. **Session Storage:** حفظ الاسم والملاحظات أثناء الجلسة، وعدّ مرات تحديث الصفحة، ومسح بيانات الجلسة.
3. **Cookies:** حفظ اسم المستخدم والمظهر النهاري/الليلي، وعرض ملفات Cookies وحذفها.

## الملفات
- `index.html` — الصفحة الرئيسية.
- `local-storage.html` و`local-storage.js` — تطبيق Local Storage.
- `session-storage.html` و`session-storage.js` — تطبيق Session Storage.
- `cookies.html` و`cookies.js` — تطبيق Cookies.
- `style.css` — تنسيق الصفحات.
- `التكليف الأصلي.pdf` — ملف التكليف المرفق.

## التشغيل
1. افتح المجلد في Visual Studio Code.
2. شغّل `index.html` باستخدام Live Server.
3. يجب توفر اتصال بالإنترنت لتحميل jQuery من CDN.

## ملاحظة تقنية مهمة
jQuery مكتبة لتسهيل التعامل مع عناصر الصفحة والأحداث، وليست بديلًا عن واجهات التخزين في المتصفح. لذلك استُخدمت:
- `localStorage` لتطبيق Local Storage.
- `sessionStorage` لتطبيق Session Storage.
- `document.cookie` لقراءة وكتابة Cookies.

تم استخدام jQuery في المحددات والأحداث وتحديث عناصر الصفحة. مدة الكوكيز في المثال 30 ثانية كما في ملف التكليف (`max-age=30`).
