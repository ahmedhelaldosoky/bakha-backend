# ⚡ الأوامر المهمة - Bakha Net

## 📦 Artisan Commands

### التثبيت والإعداد

```bash
# توليد مفتاح التطبيق
php artisan key:generate

# تشغيل Migrations (إنشاء الجداول)
php artisan migrate

# تشغيل Migrations مع حذف البيانات القديمة
php artisan migrate:fresh

# Rollback آخر Migration
php artisan migrate:rollback

# Rollback كل Migrations
php artisan migrate:reset

# تشغيل Seeders (إضافة بيانات تجريبية)
php artisan db:seed

# تشغيل Seeder محدد
php artisan db:seed --class=UserSeeder

# Migrate + Seed معاً
php artisan migrate:fresh --seed
```

---

## 🚀 تشغيل السيرفر

```bash
# تشغيل Development Server
php artisan serve

# تشغيل على Port محدد
php artisan serve --port=8080

# تشغيل على Host محدد (للوصول من الخارج)
php artisan serve --host=0.0.0.0

# تشغيل مع Port و Host
php artisan serve --host=0.0.0.0 --port=8000
```

---

## 🗑️ مسح Cache

```bash
# مسح كل أنواع الـ Cache
php artisan optimize:clear

# مسح Application Cache
php artisan cache:clear

# مسح Config Cache
php artisan config:clear

# مسح Route Cache
php artisan route:clear

# مسح View Cache
php artisan view:clear

# مسح Compiled Classes
php artisan clear-compiled
```

---

## ⚡ تحسين الأداء (Production)

```bash
# Cache الإعدادات
php artisan config:cache

# Cache الـ Routes
php artisan route:cache

# Cache الـ Views
php artisan view:cache

# Optimize Autoloader
composer dump-autoload --optimize

# تحسين شامل
php artisan optimize
```

---

## 🔍 معلومات النظام

```bash
# عرض معلومات Laravel
php artisan about

# عرض Routes المتاحة
php artisan route:list

# عرض Routes بتفاصيل أكثر
php artisan route:list -v

# البحث في Routes
php artisan route:list --path=subscribers

# عرض Middleware
php artisan route:list --middleware

# قائمة Commands المتاحة
php artisan list

# مساعدة لأمر محدد
php artisan help migrate
```

---

## 🗄️ قاعدة البيانات

```bash
# الاتصال بـ MySQL Shell
php artisan db

# عرض معلومات قاعدة البيانات
php artisan db:show

# عرض جداول قاعدة البيانات
php artisan db:table users

# تشغيل Query مباشرة
php artisan tinker
```

---

## 🏗️ إنشاء ملفات جديدة

### Controllers

```bash
# إنشاء Controller
php artisan make:controller TestController

# إنشاء Resource Controller
php artisan make:controller TestController --resource

# إنشاء API Controller
php artisan make:controller Api/TestController --api
```

### Models

```bash
# إنشاء Model
php artisan make:model Test

# إنشاء Model مع Migration
php artisan make:model Test -m

# إنشاء Model مع Controller و Migration
php artisan make:model Test -mcr

# إنشاء Model مع كل شيء
php artisan make:model Test --all
```

### Migrations

```bash
# إنشاء Migration
php artisan make:migration create_tests_table

# إنشاء Migration لتعديل جدول
php artisan make:migration add_column_to_tests_table

# إنشاء Migration مع جدول محدد
php artisan make:migration create_tests_table --create=tests
```

### Seeders

```bash
# إنشاء Seeder
php artisan make:seeder TestSeeder
```

### Middleware

```bash
# إنشاء Middleware
php artisan make:middleware CheckRole
```

### Requests (Validation)

```bash
# إنشاء Form Request
php artisan make:request StoreSubscriberRequest
```

---

## 🔐 المستخدمين

```bash
# إنشاء مستخدم جديد عبر Tinker
php artisan tinker

# ثم اكتب:
$user = new App\Models\User();
$user->name = 'Test User';
$user->email = 'test@example.com';
$user->password = Hash::make('password');
$user->role = 'admin';
$user->save();
```

---

## 🧪 الاختبار والتطوير

```bash
# تشغيل Tinker (REPL للتجربة)
php artisan tinker

# أمثلة Tinker:
# عرض عدد المشتركين
App\Models\Subscriber::count()

# عرض آخر 5 مشتركين
App\Models\Subscriber::latest()->take(5)->get()

# إنشاء مشترك تجريبي
$sub = App\Models\Subscriber::create([
    'username' => 'test001',
    'password' => 'test123',
    'full_name' => 'Test User',
    'package_id' => 1,
    'status' => 'pending',
    'created_by' => 1
]);

# تفعيل المشترك
$sub->activate();

# عرض المشتركين النشطين
App\Models\Subscriber::where('status', 'active')->count()
```

---

## 📊 Logs

```bash
# عرض آخر 50 سطر من Logs
tail -50 storage/logs/laravel.log

# متابعة Logs في الوقت الفعلي
tail -f storage/logs/laravel.log

# مسح Logs
rm storage/logs/laravel.log
echo "" > storage/logs/laravel.log
```

---

## 🔧 Composer Commands

```bash
# تثبيت Dependencies
composer install

# تثبيت للإنتاج (بدون Dev Dependencies)
composer install --no-dev --optimize-autoloader

# تحديث Packages
composer update

# إضافة Package جديد
composer require vendor/package

# إزالة Package
composer remove vendor/package

# إعادة توليد Autoload
composer dump-autoload

# تحسين Autoload
composer dump-autoload --optimize

# عرض Packages المثبتة
composer show

# البحث عن Package
composer search package-name

# معلومات عن Package
composer info vendor/package
```

---

## 🗃️ MySQL Commands

```bash
# الدخول إلى MySQL
mysql -u root -p

# Backup قاعدة البيانات
mysqldump -u root -p bakha_net > backup.sql

# Backup مع التاريخ
mysqldump -u root -p bakha_net > backup_$(date +%Y%m%d_%H%M%S).sql

# Restore من Backup
mysql -u root -p bakha_net < backup.sql

# عرض الجداول
mysql -u root -p -e "SHOW TABLES FROM bakha_net;"

# عرض عدد السجلات في جدول
mysql -u root -p -e "SELECT COUNT(*) FROM bakha_net.subscribers;"
```

---

## 🐧 Linux System Commands

```bash
# عرض المساحة المتاحة
df -h

# عرض استهلاك الذاكرة
free -h

# عرض العمليات الجارية
ps aux | grep php

# عرض الـ Ports المفتوحة
netstat -tulpn | grep LISTEN

# إعادة تشغيل Nginx
sudo systemctl restart nginx

# إعادة تشغيل MySQL
sudo systemctl restart mysql

# إعادة تشغيل FreeRADIUS
sudo systemctl restart freeradius

# عرض حالة الخدمات
sudo systemctl status nginx
sudo systemctl status mysql
sudo systemctl status freeradius
```

---

## 🔥 FreeRADIUS Commands

```bash
# تشغيل FreeRADIUS في وضع Debug
sudo freeradius -X

# إيقاف FreeRADIUS
sudo systemctl stop freeradius

# تشغيل FreeRADIUS
sudo systemctl start freeradius

# إعادة تشغيل FreeRADIUS
sudo systemctl restart freeradius

# اختبار مصادقة RADIUS
radtest username password localhost 0 testing123

# اختبار مع NAS محدد
radtest user001 pass001 192.168.1.1 0 testing123

# عرض Logs
sudo tail -f /var/log/freeradius/radius.log
```

---

## 🔥 Git Commands (اختياري)

```bash
# تهيئة Git Repository
git init

# إضافة Remote
git remote add origin https://github.com/user/repo.git

# إضافة الملفات
git add .

# Commit
git commit -m "Initial commit"

# Push للـ Remote
git push -u origin main

# عرض الحالة
git status

# عرض التغييرات
git diff

# عرض Logs
git log --oneline

# إنشاء Branch جديد
git checkout -b feature/new-feature

# التبديل بين Branches
git checkout main
```

---

## 📦 Cron Jobs (للمهام المجدولة)

```bash
# فتح Crontab
crontab -e

# أمثلة:

# فحص الاشتراكات المنتهية كل ساعة
0 * * * * php /path/to/artisan schedule:run

# Backup يومي عند 2 صباحاً
0 2 * * * mysqldump -u root -p'password' bakha_net > /backups/bakha_$(date +\%Y\%m\%d).sql

# مسح Logs القديمة كل أسبوع
0 3 * * 0 find /path/to/storage/logs -name "*.log" -mtime +30 -delete

# إعادة تشغيل FreeRADIUS يومياً عند 3 صباحاً
0 3 * * * systemctl restart freeradius
```

---

## 🧹 الصيانة والتنظيف

```bash
# مسح ملفات الـ Session القديمة
php artisan session:gc

# مسح Jobs الفاشلة
php artisan queue:flush

# تنظيف Views القديمة
find storage/framework/views -type f -delete

# تنظيف Cache القديم
find storage/framework/cache -type f -name "*.php" -delete

# إصلاح الصلاحيات
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

---

## 🔍 استكشاف الأخطاء

```bash
# التحقق من PHP Version
php -v

# التحقق من Extensions المثبتة
php -m

# التحقق من إعدادات PHP
php --ini

# اختبار إعدادات Nginx
sudo nginx -t

# اختبار Composer
composer diagnose

# التحقق من Database Connection
php artisan db:monitor

# عرض معلومات البيئة
php artisan env
```

---

## 📚 أوامر مفيدة إضافية

```bash
# إنشاء Symbolic Link للـ Storage
php artisan storage:link

# عرض Environment Variables
php artisan env

# توليد IDE Helper (إذا مثبت)
php artisan ide-helper:generate

# عرض معلومات Laravel
php artisan --version

# عرض PHP Info
php -i | grep -i mysql
```

---

## 🎯 أوامر سريعة للتطوير

```bash
# إعداد سريع من الصفر
composer install && cp .env.example .env && php artisan key:generate && php artisan migrate:fresh --seed

# تحديث وتنظيف
php artisan optimize:clear && composer dump-autoload && php artisan optimize

# Backup سريع
mysqldump -u root -p bakha_net > backup_$(date +%Y%m%d).sql && tar -czf files_$(date +%Y%m%d).tar.gz storage public

# Reset كامل (حذر!)
php artisan migrate:fresh --seed && php artisan cache:clear && php artisan config:clear
```

---

**حفظ هذه الأوامر سيسهل عليك كثيراً! 🚀**

**© 2026 Bakha Net Team**
