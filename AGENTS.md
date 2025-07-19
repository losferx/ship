# قرارات تقنية وتوثيق المشروع

## البنية التقنية (Tech Stack)

*   **تطبيقات الموبايل (Frontend):** سيتم استخدام **Flutter** لضمان التوافق مع نظامي التشغيل iOS و Android من قاعدة كود واحدة.
*   **لوحة التحكم (Admin Panel):** سيتم استخدام إطار العمل **Laravel** بلغة PHP.
*   **الواجهة الخلفية (Backend API):** سيتم استخدام **Laravel** أيضًا لتوفير واجهة برمجة التطبيقات (API) لتطبيقات الموبايل.
*   **قاعدة البيانات (Database):** سيتم استخدام **MySQL**.
*   **المصادقة (Authentication):** سيتم استخدام **Laravel Sanctum/Passport** للمصادقة المستندة إلى التوكن، مع تكامل لـ Google OAuth.
*   **التخزين (Storage):** سيتم استخدام **Amazon S3** أو التخزين المحلي المدار عبر Laravel لتخزين الملفات المرفوعة.
*   **الإشعارات (Notifications):** سيتم استخدام **Firebase Cloud Messaging (FCM)** من خلال إضافة Laravel.

## أوامر شائعة

### الواجهة الخلفية و لوحة التحكم (Laravel)
*   **تشغيل السيرفر المحلي:** `php artisan serve`
*   **تشغيل الاختبارات:** `php artisan test`
*   **عمل migrations:** `php artisan migrate`

### تطبيقات الموبايل (Flutter)
*   **تشغيل التطبيق:** `flutter run`
*   **بناء التطبيق (Android):** `flutter build apk --release`
*   **بناء التطبيق (iOS):** `flutter build ipa --release`

## إرشادات التصميم

*   **اللغة:** دعم كامل للغتين العربية والإنجليزية (RTL/LTR).
*   **الواجهة:** تصميم عصري واحترافي يركز على تجربة المستخدم.
