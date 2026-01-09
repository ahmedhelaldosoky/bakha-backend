# 🚀 ابدأ من هنا - START HERE

## 👋 مرحباً بك في Bakha Net!

هذا المستند هو نقطة البداية لتشغيل المشروع.

---

## 📋 قائمة فحص سريعة

قبل البدء، تأكد من توفر:

- [ ] PHP 8.1 أو أحدث
- [ ] Composer (لإدارة Dependencies)
- [ ] MySQL 8.0 أو أحدث
- [ ] محرر نصوص (VSCode, Sublime, etc.)

---

## ⚡ تشغيل سريع (5 دقائق)

### الخطوة 1: نسخ ملف البيئة

```bash
cp .env.example .env
```

### الخطوة 2: تعديل إعدادات قاعدة البيانات

افتح ملف `.env` وعدّل:

```env
DB_DATABASE=bakha_net
DB_USERNAME=root
DB_PASSWORD=your_password_here
```

### الخطوة 3: إنشاء قاعدة البيانات

```bash
mysql -u root -p
```

ثم اكتب:

```sql
CREATE DATABASE bakha_net CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### الخطوة 4: تثبيت وإعداد

```bash
# تثبيت Dependencies
composer install

# توليد مفتاح التطبيق
php artisan key:generate

# إنشاء الجداول
php artisan migrate

# إضافة بيانات تجريبية
php artisan db:seed
```

### الخطوة 5: تشغيل السيرفر

```bash
php artisan serve
```

### الخطوة 6: افتح المتصفح

```
http://localhost:8000
```

### الخطوة 7: تسجيل الدخول

```
Email: admin@bakhanet.com
Password: admin123
```

---

## ✅ تحقق من التثبيت

بعد تسجيل الدخول، يجب أن ترى:

1. ✅ لوحة التحكم بها إحصائيات
2. ✅ عدد المشتركين: 5
3. ✅ قائمة المشتركين تعمل
4. ✅ قائمة الباقات تعرض 5 باقات

إذا رأيت كل هذا، فالتهانينا! 🎉 النظام يعمل بشكل صحيح.

---

## 📚 الخطوة التالية

### 1️⃣ غيّر كلمة المرور

```
الملف الشخصي > تغيير كلمة المرور
```

### 2️⃣ أضف باقاتك الحقيقية

```
القائمة > الباقات > إضافة باقة جديدة
```

### 3️⃣ أضف أجهزة NAS

```
القائمة > NAS > إضافة NAS جديد
```

### 4️⃣ أضف IP Pools

```
القائمة > IP Pools > إضافة نطاق
```

### 5️⃣ أضف مشتركاً حقيقياً

```
القائمة > المشتركون > إضافة مشترك
```

---

## 📖 قراءة إضافية

حسب احتياجك، راجع هذه الملفات:

### للمبتدئين:
- 📗 [QUICK_START.md](QUICK_START.md) - تشغيل سريع في 5 دقائق

### للتثبيت المتقدم:
- 📘 [INSTALLATION.md](INSTALLATION.md) - دليل تفصيلي لجميع أنظمة التشغيل

### لفهم المشروع:
- 📕 [PROJECT_SUMMARY.md](PROJECT_SUMMARY.md) - ملخص شامل للمشروع
- 📙 [FEATURES.md](FEATURES.md) - قائمة بـ 200+ ميزة

### للاستخدام اليومي:
- 📔 [README.md](README.md) - التوثيق الكامل
- 📓 [COMMANDS.md](COMMANDS.md) - جميع الأوامر المفيدة

---

## ❓ المشاكل الشائعة

### المشكلة: لا يمكن الاتصال بقاعدة البيانات

**الحل:**
1. تأكد من تشغيل MySQL
2. تحقق من بيانات الاتصال في `.env`
3. جرب:
```bash
php artisan config:clear
```

### المشكلة: خطأ 500

**الحل:**
1. تحقق من الصلاحيات:
```bash
chmod -R 775 storage bootstrap/cache
```
2. امسح الـ Cache:
```bash
php artisan cache:clear
```

### المشكلة: Class not found

**الحل:**
```bash
composer dump-autoload
```

---

## 🎯 إعداد FreeRADIUS (اختياري)

إذا أردت ربط النظام بـ FreeRADIUS:

### Ubuntu/Debian:

```bash
# تثبيت
sudo apt install -y freeradius freeradius-mysql

# إعداد
sudo nano /etc/freeradius/3.0/mods-available/sql

# عدّل بيانات الاتصال:
server = "localhost"
login = "root"
password = "your_password"
radius_db = "bakha_net"

# تفعيل
sudo ln -s /etc/freeradius/3.0/mods-available/sql /etc/freeradius/3.0/mods-enabled/

# تشغيل
sudo systemctl restart freeradius
```

### اختبار RADIUS:

```bash
radtest user001 pass001 localhost 0 testing123
```

يجب أن ترى: `Received Access-Accept`

---

## 📊 ماذا يوجد في المشروع؟

```
bakha-backend/
├── 📂 app/
│   ├── Http/Controllers/     ← 8 Controllers
│   ├── Models/              ← 10 Models
│   └── Middleware/          ← 2 Middleware
├── 📂 database/
│   ├── migrations/          ← 12 Migrations (الجداول)
│   └── seeders/             ← 4 Seeders (بيانات تجريبية)
├── 📂 routes/
│   ├── web.php             ← 25+ Web Routes
│   └── api.php             ← RADIUS API Routes
├── 📂 resources/views/     ← Frontend (Blade Templates)
├── 📂 public/              ← CSS & JavaScript
├── 📂 config/              ← Configuration Files
└── 📄 .env                 ← Environment Settings
```

---

## 🎓 نصائح مفيدة

### 1️⃣ استخدم Tinker للتجربة

```bash
php artisan tinker

# جرب:
App\Models\Subscriber::count()
App\Models\Package::all()
```

### 2️⃣ راقب Logs

```bash
tail -f storage/logs/laravel.log
```

### 3️⃣ اعمل Backup بانتظام

```bash
mysqldump -u root -p bakha_net > backup.sql
```

### 4️⃣ استخدم Git

```bash
git init
git add .
git commit -m "Initial commit"
```

---

## 🔐 ملاحظات أمان مهمة

### قبل الإنتاج:

1. ✅ غيّر كلمات المرور الافتراضية
2. ✅ فعّل HTTPS
3. ✅ أوقف Debug Mode في `.env`:
```env
APP_DEBUG=false
APP_ENV=production
```
4. ✅ حسّن الأداء:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
5. ✅ فعّل Firewall

---

## 📞 تحتاج مساعدة؟

### الموارد:
- 📧 Email: support@bakhanet.com
- 🌐 Website: www.bakhanet.com
- 📚 Documentation: راجع الملفات في المجلد

### أين تجد المساعدة:
1. راجع [INSTALLATION.md](INSTALLATION.md) للمشاكل التقنية
2. راجع [FEATURES.md](FEATURES.md) لفهم المميزات
3. راجع [COMMANDS.md](COMMANDS.md) للأوامر
4. تحقق من `storage/logs/laravel.log` للأخطاء

---

## 🎉 كل شيء جاهز!

إذا وصلت إلى هنا ونجح كل شيء، فمبروك! 🎊

النظام الآن جاهز للاستخدام. استمتع!

---

## 🗺️ خارطة الطريق

### الآن:
✅ تشغيل النظام
✅ استكشاف المميزات
✅ إضافة بياناتك

### بعد أسبوع:
✅ إعداد FreeRADIUS
✅ ربط أجهزة NAS
✅ اختبار مع مشتركين حقيقيين

### بعد شهر:
✅ نقل للإنتاج
✅ إعداد Backup تلقائي
✅ مراقبة الأداء

---

<div align="center">

**بالتوفيق! 🚀**

**© 2026 Bakha Net Team**

</div>
