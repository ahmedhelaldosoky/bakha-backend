# 🌐 Bakha Net - RADIUS Management System

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![FreeRADIUS](https://img.shields.io/badge/FreeRADIUS-3.0+-0078D4?style=for-the-badge)

**نظام إدارة مشتركي الإنترنت المتكامل مع FreeRADIUS**

</div>

---

## 📋 المحتويات

- [نظرة عامة](#-نظرة-عامة)
- [المميزات](#-المميزات)
- [متطلبات التشغيل](#-متطلبات-التشغيل)
- [التثبيت](#-التثبيت)
- [الإعدادات](#-الإعدادات)
- [استخدام النظام](#-استخدام-النظام)
- [هيكل المشروع](#-هيكل-المشروع)
- [API Documentation](#-api-documentation)

---

## 🌟 نظرة عامة

**Bakha Net** هو نظام إدارة شامل لمزودي خدمات الإنترنت (ISP) مبني على Laravel ومتكامل مع FreeRADIUS. يوفر النظام واجهة حديثة وسهلة لإدارة المشتركين والباقات وعناوين IP والخدمات.

### الهدف
توفير حل متكامل لإدارة المشتركين ومراقبة استخدامهم للإنترنت مع دعم RADIUS الكامل.

---

## ✨ المميزات

### 🎯 إدارة المشتركين
- ✅ إضافة وتعديل وحذف المشتركين
- ✅ تفعيل وإيقاف الاشتراكات
- ✅ تجديد الاشتراكات تلقائياً
- ✅ مراقبة حالة الاتصال (Online/Offline)
- ✅ عرض استهلاك البيانات
- ✅ إدارة عناوين IP الثابتة

### 📦 إدارة الباقات
- ✅ إنشاء باقات متعددة بأسعار مختلفة
- ✅ تحديد سرعات التحميل والرفع
- ✅ تحديد حصة البيانات (محدودة/غير محدودة)
- ✅ دعم اللغتين العربية والإنجليزية

### 🖥️ إدارة NAS (Network Access Servers)
- ✅ إضافة وإدارة أجهزة NAS
- ✅ دعم Cisco, MikroTik, وغيرها
- ✅ مراقبة حالة الأجهزة

### 🔢 إدارة IP Pools
- ✅ إنشاء مجموعات IP
- ✅ إضافة نطاقات IP بشكل جماعي
- ✅ تعيين وتحرير عناوين IP
- ✅ مراقبة حالة الاستخدام

### 📊 لوحة التحكم
- ✅ إحصائيات شاملة للنظام
- ✅ عدد المشتركين الكلي
- ✅ المتصلون الآن
- ✅ الاشتراكات المنتهية قريباً
- ✅ رسوم بيانية لنشاط الشبكة

### 🔐 الأمان والمصادقة
- ✅ نظام تسجيل دخول آمن
- ✅ أدوار متعددة (Admin, Moderator)
- ✅ تشفير كلمات المرور
- ✅ CSRF Protection

### 🌍 متعدد اللغات
- ✅ دعم اللغة العربية والإنجليزية
- ✅ تبديل اللغة بسهولة
- ✅ RTL/LTR Support

### 🎨 واجهة المستخدم
- ✅ تصميم حديث وعصري
- ✅ Dark Mode / Light Mode
- ✅ Responsive Design
- ✅ رسوم متحركة سلسة

---

## 🔧 متطلبات التشغيل

### متطلبات أساسية
- PHP >= 8.1
- Composer
- MySQL >= 8.0 أو MariaDB >= 10.3
- Nginx أو Apache
- Node.js & NPM (اختياري)

### متطلبات اختيارية
- FreeRADIUS 3.0+
- Redis (للـ Cache)

---

## 📥 التثبيت

### 1. تحميل المشروع

```bash
git clone https://github.com/your-repo/bakha-backend.git
cd bakha-backend
```

### 2. تثبيت Dependencies

```bash
composer install
```

### 3. إعداد البيئة

```bash
cp .env.example .env
php artisan key:generate
```

### 4. تعديل ملف `.env`

```env
APP_NAME="Bakha Net"
APP_URL=http://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bakha_net
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. إنشاء قاعدة البيانات

```bash
mysql -u root -p
CREATE DATABASE bakha_net;
EXIT;
```

### 6. تشغيل Migrations و Seeders

```bash
php artisan migrate
php artisan db:seed
```

### 7. إعداد الصلاحيات

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 8. تشغيل السيرفر

```bash
php artisan serve
```

النظام الآن يعمل على: `http://localhost:8000`

---

## ⚙️ الإعدادات

### بيانات تسجيل الدخول الافتراضية

**Admin:**
- Email: `admin@bakhanet.com`
- Password: `admin123`

**Moderator:**
- Email: `mod@bakhanet.com`
- Password: `mod123`

> ⚠️ **تحذير:** قم بتغيير كلمات المرور فوراً بعد التثبيت!

### إعداد FreeRADIUS

1. تثبيت FreeRADIUS:
```bash
sudo apt-get install freeradius freeradius-mysql
```

2. ربط FreeRADIUS بقاعدة البيانات:
```bash
sudo nano /etc/freeradius/3.0/mods-available/sql
```

3. تفعيل SQL Module:
```bash
sudo ln -s /etc/freeradius/3.0/mods-available/sql /etc/freeradius/3.0/mods-enabled/
```

4. إعادة تشغيل FreeRADIUS:
```bash
sudo systemctl restart freeradius
```

---

## 🚀 استخدام النظام

### إدارة المشتركين

#### إضافة مشترك جديد
1. اذهب إلى **المشتركون** > **إضافة مشترك**
2. املأ البيانات المطلوبة
3. اختر الباقة المناسبة
4. فعّل الخيار "تفعيل الآن" إذا أردت تفعيل المشترك مباشرة
5. احفظ

#### تفعيل مشترك
```
الإجراء: اضغط على زر "تفعيل" بجانب المشترك
النتيجة: يتم إنشاء entries في RADIUS وبدء الاشتراك
```

#### تجديد اشتراك
```
الإجراء: اضغط على زر "تجديد" بجانب المشترك
النتيجة: تمديد فترة الاشتراك حسب مدة الباقة
```

### إدارة الباقات

#### إنشاء باقة جديدة
1. اذهب إلى **الباقات** > **إضافة باقة**
2. حدد الاسم بالعربية والإنجليزية
3. حدد السعر والمدة
4. حدد السرعات (مثال: 10M, 20M, 50M)
5. حدد حصة البيانات (اتركها فارغة للباقات غير المحدودة)
6. احفظ

### إدارة IP Pools

#### إضافة نطاق IP
1. اذهب إلى **IP Pools** > **إضافة نطاق**
2. حدد اسم المجموعة
3. حدد IP البداية والنهاية
4. حدد Subnet Mask و Gateway
5. احفظ

---

## 📁 هيكل المشروع

```
bakha-backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── SubscriberController.php
│   │   │   ├── PackageController.php
│   │   │   ├── NasController.php
│   │   │   ├── IpPoolController.php
│   │   │   ├── SystemController.php
│   │   │   └── Api/
│   │   │       └── RadiusApiController.php
│   │   └── Middleware/
│   │       ├── CheckUserActive.php
│   │       └── AdminOnly.php
│   └── Models/
│       ├── User.php
│       ├── Subscriber.php
│       ├── Package.php
│       ├── Nas.php
│       ├── IpPool.php
│       ├── Radcheck.php
│       ├── Radreply.php
│       ├── Radacct.php
│       └── Radpostauth.php
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_users_table.php
│   │   ├── 2024_01_01_000002_create_packages_table.php
│   │   ├── 2024_01_01_000003_create_subscribers_table.php
│   │   ├── 2024_01_01_000004_create_nas_table.php
│   │   ├── 2024_01_01_000005_create_ip_pools_table.php
│   │   ├── 2024_01_01_000006_create_radcheck_table.php
│   │   ├── 2024_01_01_000007_create_radreply_table.php
│   │   ├── 2024_01_01_000008_create_radgroupcheck_table.php
│   │   ├── 2024_01_01_000009_create_radgroupreply_table.php
│   │   ├── 2024_01_01_000010_create_radusergroup_table.php
│   │   ├── 2024_01_01_000011_create_radacct_table.php
│   │   └── 2024_01_01_000012_create_radpostauth_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── UserSeeder.php
│       ├── PackageSeeder.php
│       ├── NasSeeder.php
│       └── SubscriberSeeder.php
├── resources/
│   └── views/
│       └── admin/
├── routes/
│   ├── web.php
│   └── api.php
├── public/
│   ├── css/
│   │   └── admin.css
│   └── js/
│       └── admin.js
└── config/
    ├── app.php
    └── database.php
```

---

## 📡 API Documentation

### Authentication Endpoint

#### POST `/api/radius/authorize`

التحقق من بيانات المستخدم للمصادقة

**Request:**
```json
{
  "username": "user001",
  "password": "pass001"
}
```

**Response (Success):**
```json
{
  "success": true,
  "message": "Access granted",
  "user": {
    "username": "user001",
    "package": "باقة الذهبية",
    "end_date": "2024-02-15 10:30:00",
    "download_speed": "50M",
    "upload_speed": "25M",
    "static_ip": null
  }
}
```

### Accounting Endpoint

#### POST `/api/radius/accounting`

تسجيل بيانات الاستخدام

**Request (Start):**
```json
{
  "Acct-Status-Type": "Start",
  "Acct-Session-Id": "abc123",
  "User-Name": "user001",
  "NAS-IP-Address": "192.168.1.1",
  "Framed-IP-Address": "10.0.0.5"
}
```

**Request (Stop):**
```json
{
  "Acct-Status-Type": "Stop",
  "Acct-Session-Id": "abc123",
  "User-Name": "user001",
  "Acct-Session-Time": 3600,
  "Acct-Input-Octets": 104857600,
  "Acct-Output-Octets": 524288000
}
```

### Check User Status

#### GET `/api/radius/check-user/{username}`

الحصول على معلومات المستخدم

**Response:**
```json
{
  "username": "user001",
  "full_name": "محمد أحمد",
  "status": "active",
  "package": "باقة الذهبية",
  "start_date": "2024-01-05 10:30:00",
  "end_date": "2024-02-05 10:30:00",
  "days_remaining": 25,
  "is_online": true,
  "total_data_usage": 150.5
}
```

---

## 🗃️ قاعدة البيانات

### الجداول الرئيسية

#### `users`
إدارة مستخدمي النظام (Admin, Moderator)

#### `subscribers`
بيانات المشتركين الكاملة

#### `packages`
الباقات المتاحة وتفاصيلها

#### `nas`
أجهزة Network Access Servers

#### `ip_pools`
مجموعات عناوين IP

### جداول RADIUS

#### `radcheck`
بيانات المصادقة للمشتركين

#### `radreply`
إعدادات الرد (السرعات، الحدود)

#### `radacct`
سجل الاستخدام والجلسات

#### `radpostauth`
سجل محاولات تسجيل الدخول

---

## 🛠️ صيانة النظام

### مسح الذاكرة المؤقتة

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Backup قاعدة البيانات

```bash
mysqldump -u root -p bakha_net > backup_$(date +%Y%m%d).sql
```

### Restore من Backup

```bash
mysql -u root -p bakha_net < backup_20240115.sql
```

---

## 📝 ملاحظات مهمة

1. **الأمان:**
   - قم بتغيير كلمات المرور الافتراضية فوراً
   - استخدم HTTPS في بيئة الإنتاج
   - قم بعمل Backup دوري لقاعدة البيانات

2. **الأداء:**
   - استخدم Redis للـ Cache في بيئة الإنتاج
   - قم بتحسين جداول قاعدة البيانات بانتظام
   - راقب استهلاك الموارد

3. **التحديثات:**
   - تابع تحديثات Laravel بانتظام
   - اختبر التحديثات في بيئة التطوير أولاً

---

## 📧 الدعم والتواصل

- **GitHub:** [Repository Link]
- **Email:** support@bakhanet.com
- **الموقع:** www.bakhanet.com

---

## 📜 الترخيص

هذا المشروع مرخص تحت [MIT License](LICENSE)

---

## 👥 المساهمون

- **Development Team:** Bakha Net Team
- **Version:** 1.0.0
- **Last Update:** 2026-01-09

---

<div align="center">

**صُنع بـ ❤️ في مصر**

**© 2026 Bakha Net. All rights reserved.**

</div>
