# ⚡ البدء السريع - Bakha Net

## 🚀 تشغيل المشروع في 5 دقائق

### المتطلبات
- PHP 8.1+
- MySQL 8.0+
- Composer

---

## 📝 الخطوات

### 1️⃣ إعداد البيئة

```bash
# انسخ ملف البيئة
cp .env.example .env

# عدّل ملف .env
nano .env
```

**غيّر هذه القيم:**
```env
DB_DATABASE=bakha_net
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 2️⃣ إنشاء قاعدة البيانات

```bash
mysql -u root -p
```

```sql
CREATE DATABASE bakha_net CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### 3️⃣ تثبيت وإعداد

```bash
# تثبيت Dependencies
composer install

# توليد مفتاح التطبيق
php artisan key:generate

# تشغيل Migrations
php artisan migrate

# إضافة بيانات تجريبية
php artisan db:seed
```

### 4️⃣ تشغيل السيرفر

```bash
php artisan serve
```

### 5️⃣ افتح المتصفح

```
http://localhost:8000
```

**تسجيل الدخول:**
- Email: `admin@bakhanet.com`
- Password: `admin123`

---

## ✅ تحقق من التثبيت

### اختبار Dashboard
1. سجّل الدخول
2. يجب أن ترى:
   - إجمالي المشتركين: **5**
   - صفحة المشتركين تعمل
   - صفحة الباقات تعمل

### اختبار إضافة مشترك
1. اذهب إلى **المشتركون** > **إضافة مشترك**
2. املأ البيانات
3. احفظ
4. يجب أن يظهر المشترك في القائمة

---

## 🔧 إعداد FreeRADIUS (اختياري)

### Ubuntu/Debian

```bash
# تثبيت FreeRADIUS
sudo apt install -y freeradius freeradius-mysql

# إعداد SQL
sudo nano /etc/freeradius/3.0/mods-available/sql
```

**عدّل:**
```conf
server = "localhost"
login = "root"
password = "your_password"
radius_db = "bakha_net"
```

```bash
# تفعيل SQL Module
sudo ln -s /etc/freeradius/3.0/mods-available/sql /etc/freeradius/3.0/mods-enabled/

# تشغيل
sudo systemctl restart freeradius

# اختبار
sudo freeradius -X
```

### اختبار RADIUS

```bash
# اختبار مشترك تجريبي
radtest user001 pass001 localhost 0 testing123

# النتيجة المتوقعة:
# Received Access-Accept
```

---

## 📱 استخدام سريع

### إضافة باقة جديدة
```
القائمة > الباقات > إضافة باقة
```

### إضافة مشترك
```
القائمة > المشتركون > إضافة مشترك
```

### تفعيل مشترك
```
المشتركون > [اسم المشترك] > تفعيل
```

### مراقبة الاستخدام
```
المشتركون > [اسم المشترك] > عرض التفاصيل
```

---

## 🐛 حل المشاكل السريع

### خطأ: Connection refused
```bash
# تأكد من تشغيل MySQL
sudo systemctl start mysql
```

### خطأ: Permission denied
```bash
# إصلاح الصلاحيات
chmod -R 775 storage bootstrap/cache
```

### خطأ: Class not found
```bash
# أعد تحميل Autoload
composer dump-autoload
```

### مسح Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

---

## 📚 الخطوات التالية

1. ✅ غيّر كلمة المرور الافتراضية
2. ✅ أضف باقاتك الحقيقية
3. ✅ أضف أجهزة NAS
4. ✅ أضف IP Pools
5. ✅ اربط FreeRADIUS
6. ✅ اختبر الاتصال

---

## 🔗 روابط مفيدة

- [التوثيق الكامل](README.md)
- [دليل التثبيت المفصل](INSTALLATION.md)
- [ملخص المشروع](PROJECT_SUMMARY.md)
- [سجل التغييرات](CHANGELOG.md)

---

## ✨ نصائح

### للتطوير
```bash
# شغّل Server مع Auto-reload
php artisan serve --host=0.0.0.0 --port=8000

# فعّل Debug Mode في .env
APP_DEBUG=true
```

### للإنتاج
```bash
# أوقف Debug Mode
APP_DEBUG=false

# حسّن الأداء
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 🎯 API Testing

### Test Authentication
```bash
curl -X POST http://localhost:8000/api/radius/authorize \
  -H "Content-Type: application/json" \
  -d '{"username":"user001","password":"pass001"}'
```

### Test User Status
```bash
curl http://localhost:8000/api/radius/check-user/user001
```

---

## 📞 الدعم

**مشاكل؟**
1. راجع Logs: `storage/logs/laravel.log`
2. تحقق من .env
3. راجع [INSTALLATION.md](INSTALLATION.md)

**تواصل معنا:**
- Email: support@bakhanet.com
- GitHub: [Issues]

---

**مبروك! 🎉 نظامك جاهز للعمل**

**© 2026 Bakha Net**
