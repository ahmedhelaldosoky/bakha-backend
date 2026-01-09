# 📦 دليل التثبيت التفصيلي - Bakha Net

## 📋 المحتويات
1. [التثبيت على Ubuntu/Debian](#التثبيت-على-ubuntudebian)
2. [التثبيت على CentOS/RHEL](#التثبيت-على-centosrhel)
3. [التثبيت على Windows](#التثبيت-على-windows)
4. [إعداد FreeRADIUS](#إعداد-freeradius)
5. [حل المشاكل الشائعة](#حل-المشاكل-الشائعة)

---

## 🐧 التثبيت على Ubuntu/Debian

### 1. تحديث النظام

```bash
sudo apt update && sudo apt upgrade -y
```

### 2. تثبيت المتطلبات الأساسية

```bash
# PHP 8.1+
sudo apt install -y php8.1 php8.1-fpm php8.1-mysql php8.1-mbstring \
php8.1-xml php8.1-curl php8.1-zip php8.1-gd php8.1-bcmath

# Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# MySQL
sudo apt install -y mysql-server

# Nginx
sudo apt install -y nginx
```

### 3. إعداد MySQL

```bash
sudo mysql_secure_installation

# إنشاء قاعدة البيانات
sudo mysql -u root -p
```

```sql
CREATE DATABASE bakha_net CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'bakha_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON bakha_net.* TO 'bakha_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 4. استنساخ المشروع

```bash
cd /var/www
sudo git clone https://github.com/your-repo/bakha-backend.git
cd bakha-backend
```

### 5. إعداد المشروع

```bash
# تثبيت Dependencies
composer install --no-dev --optimize-autoloader

# نسخ ملف البيئة
cp .env.example .env

# تعديل ملف .env
sudo nano .env
```

**تعديل البيانات التالية:**
```env
DB_DATABASE=bakha_net
DB_USERNAME=bakha_user
DB_PASSWORD=strong_password
```

```bash
# توليد مفتاح التطبيق
php artisan key:generate

# تشغيل Migrations
php artisan migrate

# تشغيل Seeders
php artisan db:seed

# إعداد الصلاحيات
sudo chown -R www-data:www-data /var/www/bakha-backend
sudo chmod -R 775 /var/www/bakha-backend/storage
sudo chmod -R 775 /var/www/bakha-backend/bootstrap/cache
```

### 6. إعداد Nginx

```bash
sudo nano /etc/nginx/sites-available/bakha-net
```

**محتوى الملف:**
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/bakha-backend/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

```bash
# تفعيل الموقع
sudo ln -s /etc/nginx/sites-available/bakha-net /etc/nginx/sites-enabled/

# اختبار إعدادات Nginx
sudo nginx -t

# إعادة تشغيل Nginx
sudo systemctl restart nginx
```

---

## 🔴 التثبيت على CentOS/RHEL

### 1. تحديث النظام

```bash
sudo yum update -y
```

### 2. تثبيت المتطلبات

```bash
# Enable EPEL & Remi repositories
sudo yum install -y epel-release
sudo yum install -y http://rpms.remirepo.net/enterprise/remi-release-8.rpm

# Install PHP 8.1
sudo yum module enable php:remi-8.1 -y
sudo yum install -y php php-fpm php-mysqlnd php-mbstring php-xml \
php-json php-zip php-gd php-bcmath

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install MySQL
sudo yum install -y mysql-server
sudo systemctl start mysqld
sudo systemctl enable mysqld

# Install Nginx
sudo yum install -y nginx
sudo systemctl start nginx
sudo systemctl enable nginx
```

### 3. متابعة نفس الخطوات من Ubuntu

اتبع الخطوات من 3 إلى 6 من قسم Ubuntu

---

## 🪟 التثبيت على Windows

### 1. تثبيت XAMPP

1. حمّل XAMPP من: https://www.apachefriends.org/
2. قم بالتثبيت مع PHP 8.1+
3. شغّل Apache و MySQL

### 2. تثبيت Composer

1. حمّل Composer من: https://getcomposer.org/
2. قم بالتثبيت

### 3. استنساخ المشروع

```bash
cd C:\xampp\htdocs
git clone https://github.com/your-repo/bakha-backend.git
cd bakha-backend
```

### 4. إعداد المشروع

```bash
composer install
copy .env.example .env
php artisan key:generate
```

### 5. إنشاء قاعدة البيانات

افتح phpMyAdmin (http://localhost/phpmyadmin) وقم بإنشاء قاعدة بيانات باسم `bakha_net`

### 6. تشغيل Migrations

```bash
php artisan migrate
php artisan db:seed
```

### 7. تشغيل المشروع

```bash
php artisan serve
```

افتح المتصفح: http://localhost:8000

---

## 📡 إعداد FreeRADIUS

### 1. تثبيت FreeRADIUS

**Ubuntu/Debian:**
```bash
sudo apt install -y freeradius freeradius-mysql freeradius-utils
```

**CentOS/RHEL:**
```bash
sudo yum install -y freeradius freeradius-mysql freeradius-utils
```

### 2. إعداد SQL Module

```bash
sudo nano /etc/freeradius/3.0/mods-available/sql
```

**قم بالتعديل:**
```conf
sql {
    driver = "rlm_sql_mysql"
    dialect = "mysql"

    server = "localhost"
    port = 3306
    login = "bakha_user"
    password = "strong_password"

    radius_db = "bakha_net"

    read_clients = yes
}
```

### 3. تفعيل SQL Module

```bash
sudo ln -s /etc/freeradius/3.0/mods-available/sql /etc/freeradius/3.0/mods-enabled/
```

### 4. إعداد الـ Clients (NAS)

```bash
sudo nano /etc/freeradius/3.0/clients.conf
```

**أضف:**
```conf
client mikrotik {
    ipaddr = 192.168.1.1
    secret = testing123
    shortname = mikrotik-main
}
```

### 5. تشغيل FreeRADIUS

```bash
# Stop the service first
sudo systemctl stop freeradius

# Test in debug mode
sudo freeradius -X

# If everything is OK, start the service
sudo systemctl start freeradius
sudo systemctl enable freeradius
```

### 6. اختبار RADIUS

```bash
# Test authentication
radtest user001 pass001 localhost 0 testing123

# Expected output:
# Received Access-Accept
```

---

## 🔧 حل المشاكل الشائعة

### مشكلة: خطأ في الاتصال بقاعدة البيانات

**الحل:**
```bash
# تحقق من عمل MySQL
sudo systemctl status mysql

# تحقق من بيانات الاتصال في .env
php artisan config:clear
```

### مشكلة: خطأ 500 Internal Server Error

**الحل:**
```bash
# تحقق من الصلاحيات
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# تفعيل Debug Mode
# في .env غير
APP_DEBUG=true

# امسح الـ Cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

### مشكلة: FreeRADIUS لا يعمل

**الحل:**
```bash
# شغّل في وضع Debug
sudo freeradius -X

# تحقق من إعدادات SQL
sudo nano /etc/freeradius/3.0/mods-available/sql

# تحقق من Logs
sudo tail -f /var/log/freeradius/radius.log
```

### مشكلة: Composer Install بطيء

**الحل:**
```bash
# استخدم المرآة المحلية
composer config -g repo.packagist composer https://packagist.org

# أو استخدم
composer install --prefer-dist --no-dev
```

### مشكلة: لا يمكن الوصول للموقع من الخارج

**الحل:**
```bash
# تحقق من Firewall
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp

# تحقق من Nginx
sudo systemctl status nginx

# تحقق من DNS Settings
```

---

## 🔒 تأمين النظام (Production)

### 1. تفعيل HTTPS

```bash
# استخدم Certbot لـ SSL مجاني
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d your-domain.com
```

### 2. إيقاف Debug Mode

في `.env`:
```env
APP_DEBUG=false
APP_ENV=production
```

### 3. تفعيل Firewall

```bash
sudo ufw enable
sudo ufw allow 22/tcp   # SSH
sudo ufw allow 80/tcp   # HTTP
sudo ufw allow 443/tcp  # HTTPS
sudo ufw allow 1812/udp # RADIUS Auth
sudo ufw allow 1813/udp # RADIUS Acct
```

### 4. Backup تلقائي

أنشئ Cron Job:
```bash
crontab -e
```

أضف:
```cron
# Backup daily at 2 AM
0 2 * * * mysqldump -u bakha_user -p'strong_password' bakha_net > /backup/bakha_$(date +\%Y\%m\%d).sql
```

---

## 📞 الدعم

إذا واجهت أي مشاكل:
- راجع الـ Logs: `storage/logs/laravel.log`
- راجع FreeRADIUS Logs: `/var/log/freeradius/radius.log`
- تواصل معنا: support@bakhanet.com

---

**حظاً موفقاً! 🚀**
