# نظام عملاتي Backend PostgreSQL - v6

هذه الحزمة تكمل Backend + قاعدة البيانات PostgreSQL + لوحة التحكم + API لنظام **عملاتي**.

## الجديد في v6

- API الملف الشخصي:
  - جلب بيانات الملف الشخصي.
  - تعديل الاسم والبريد والصورة والمحافظة والمنطقة.
  - تغيير كلمة المرور.
  - حذف الحساب من داخل التطبيق وتعطيل التوكنات والأجهزة.
- صفحات قانونية جاهزة للتطبيق:
  - من نحن.
  - شروط الاستخدام.
  - سياسة الخصوصية.
  - تعليمات حذف الحساب.
  - روابط التواصل.
- إعدادات جديدة داخل لوحة التحكم:
  - واتساب الدعم.
  - فيسبوك / انستغرام / الموقع.
  - وضع الصيانة ورسالة الصيانة.
- تقارير وتصدير CSV:
  - المستخدمون.
  - سجل النقاط.
  - السحوبات.
  - التحويلات.
  - طلبات المتجر.
- دليل API داخل لوحة التحكم.
- سجل عمليات الإدارة للعمليات الحساسة.
- تسجيل Audit Log عند:
  - إضافة نقاط للمستخدم.
  - خصم نقاط من المستخدم.
  - حظر أو تفعيل المستخدم.
  - قبول / رفض / دفع طلبات السحب.
- حماية وضع الصيانة على API المحمي.

## التركيب فوق النسخة الحالية

1. أوقف السيرفر من نافذة CMD:

```cmd
Ctrl + C
```

2. فك ضغط الحزمة.

3. انسخ محتويات مجلد:

```text
amalati_backend_pg_pack_v6
```

إلى مشروعك:

```text
C:\xampp\htdocs\amalati_backend
```

ووافق على الاستبدال.

4. نفذ الأوامر التالية داخل المشروع:

```cmd
cd C:\xampp\htdocs\amalati_backend
php artisan config:clear
php artisan route:clear
php artisan migrate
php artisan route:list --path=api
```

مهم: لا تستخدم `migrate:fresh` حتى لا تنحذف بياناتك.

5. شغل السيرفر:

```cmd
php artisan serve --host=0.0.0.0 --port=8000
```

## روابط لوحة التحكم الجديدة

- التقارير والتصدير:

```text
http://127.0.0.1:8000/admin/reports
```

- سجل الإدارة:

```text
http://127.0.0.1:8000/admin/audit-logs
```

- دليل API:

```text
http://127.0.0.1:8000/admin/api-docs
```

## API الجديد في v6

كل المسارات الآتية تحتاج:

```text
Authorization: Bearer TOKEN
Accept: application/json
```

### الملف الشخصي

```text
GET  /api/v1/profile
POST /api/v1/profile/update
POST /api/v1/profile/change-password
POST /api/v1/profile/delete-account
```

### الصفحات القانونية وروابط التواصل

هذا المسار عام ولا يحتاج توكن:

```text
GET /api/v1/legal/pages
```

## أمثلة اختبار سريعة

### جلب الصفحات القانونية

```cmd
curl -X GET http://127.0.0.1:8000/api/v1/legal/pages -H "Accept: application/json"
```

### جلب الملف الشخصي

```cmd
curl -X GET http://127.0.0.1:8000/api/v1/profile ^
-H "Authorization: Bearer %TOKEN%" ^
-H "Accept: application/json"
```

### تحديث الملف الشخصي

```cmd
curl -X POST http://127.0.0.1:8000/api/v1/profile/update ^
-H "Authorization: Bearer %TOKEN%" ^
-H "Accept: application/json" ^
-H "Content-Type: application/json" ^
-d "{\"name\":\"مستخدم عملاتي\",\"governorate\":\"الأنبار\",\"area\":\"هيت\"}"
```

### تغيير كلمة المرور

```cmd
curl -X POST http://127.0.0.1:8000/api/v1/profile/change-password ^
-H "Authorization: Bearer %TOKEN%" ^
-H "Accept: application/json" ^
-H "Content-Type: application/json" ^
-d "{\"current_password\":\"12345678\",\"password\":\"12345678\",\"password_confirmation\":\"12345678\"}"
```
