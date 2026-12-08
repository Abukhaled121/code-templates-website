# Code Templates Website

موقع لإدارة قوالب الأكواد باستخدام PHP وMySQL. يتيح تصفح القوالب وإدارة التصنيفات واللغات، ويضم لوحتين للمطور والمشرف.

## التشغيل محليًا

1. ثبّت Apache وPHP مع امتداد `pdo_mysql` وMySQL أو MariaDB، أو استخدم XAMPP.
2. ضع مجلد `code-templates-website` داخل `htdocs`.
3. أنشئ قاعدة بيانات باسم `code_templates_db` بترميز `utf8mb4`. اخترها في phpMyAdmin واستورد `database/database_schema.sql`.
4. راجع إعدادات الاتصال في `src/includes/config.php`، ثم افتح `http://localhost/code-templates-website/`.

## الحسابات التجريبية

| الدور | البريد | كلمة المرور |
| --- | --- | --- |
| المشرف | `admin@example.com` | `admin123` |
| المطور | `developer@example.com` | `dev123` |

التطبيق نسخة تعليمية للتشغيل المحلي. قبل استضافته، استبدل حسابات العرض وأضف تخزين كلمات المرور باستخدام التجزئة.
