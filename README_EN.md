# 🌐 Bakha Net - RADIUS Management System

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![FreeRADIUS](https://img.shields.io/badge/FreeRADIUS-3.0+-0078D4?style=for-the-badge)

**Complete ISP Management System with FreeRADIUS Integration**

[العربية](README.md) | **English**

</div>

---

## 📖 Table of Contents

- [Overview](#-overview)
- [Features](#-features)
- [Requirements](#-requirements)
- [Installation](#-installation)
- [Quick Start](#-quick-start)
- [API Documentation](#-api-documentation)
- [Screenshots](#-screenshots)
- [Contributing](#-contributing)
- [License](#-license)

---

## 🌟 Overview

**Bakha Net** is a comprehensive ISP (Internet Service Provider) management system built with Laravel and fully integrated with FreeRADIUS. It provides a modern and intuitive interface for managing subscribers, packages, IP addresses, and network services.

### Key Objectives
- Provide a complete solution for ISP management
- Monitor subscriber internet usage in real-time
- Full RADIUS authentication and accounting support
- Easy-to-use modern interface

---

## ✨ Features

### 👥 Subscriber Management
- ✅ Full CRUD operations
- ✅ Activate/Suspend/Renew subscriptions
- ✅ Monitor connection status (Online/Offline)
- ✅ Track data usage
- ✅ Static IP assignment
- ✅ MAC address binding
- ✅ Search and filtering
- ✅ Disconnect active sessions

### 📦 Package Management
- ✅ Create multiple packages with different prices
- ✅ Set download/upload speeds
- ✅ Define data limits (unlimited/limited)
- ✅ Multilingual support (Arabic/English)
- ✅ Enable/disable packages
- ✅ Custom sorting

### 🖥️ NAS Management
- ✅ Add and manage NAS devices
- ✅ Support for Cisco, MikroTik, and others
- ✅ Test connections
- ✅ Monitor device status

### 🔢 IP Pool Management
- ✅ Create IP pools
- ✅ Bulk IP range creation
- ✅ Assign/Release IP addresses
- ✅ Track usage status
- ✅ Filter and search

### 📊 Dashboard
- ✅ Comprehensive system statistics
- ✅ Total subscribers count
- ✅ Currently online users
- ✅ Expiring subscriptions
- ✅ Network activity charts

### 🔐 Security
- ✅ Secure authentication system
- ✅ Multiple user roles (Admin, Moderator)
- ✅ Password encryption
- ✅ CSRF Protection
- ✅ SQL Injection prevention

### 🌍 Multilingual
- ✅ Arabic & English support
- ✅ Easy language switching
- ✅ RTL/LTR Support

### 🎨 Modern UI
- ✅ Clean and modern design
- ✅ Dark Mode / Light Mode
- ✅ Fully responsive
- ✅ Smooth animations

---

## 🔧 Requirements

### Essential
- PHP >= 8.1
- Composer
- MySQL >= 8.0 or MariaDB >= 10.3
- Nginx or Apache

### Optional
- FreeRADIUS 3.0+
- Redis (for caching)
- Node.js & NPM

---

## 📥 Installation

### 1. Clone the Repository

```bash
git clone https://github.com/your-repo/bakha-backend.git
cd bakha-backend
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure Database

Edit `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bakha_net
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Create Database

```bash
mysql -u root -p
CREATE DATABASE bakha_net;
EXIT;
```

### 6. Run Migrations & Seeds

```bash
php artisan migrate
php artisan db:seed
```

### 7. Start Server

```bash
php artisan serve
```

Access: `http://localhost:8000`

---

## ⚡ Quick Start

### Default Login Credentials

**Admin:**
- Email: `admin@bakhanet.com`
- Password: `admin123`

**Moderator:**
- Email: `mod@bakhanet.com`
- Password: `mod123`

> ⚠️ **Important:** Change these passwords immediately after installation!

### Test Data Included

- **Users:** 2 (Admin + Moderator)
- **Packages:** 5 (Bronze, Silver, Gold, Platinum, Trial)
- **Subscribers:** 5 (Various statuses)
- **NAS Devices:** 2
- **Sample Data:** Ready for testing

---

## 📡 API Documentation

### Authentication Endpoint

#### POST `/api/radius/authorize`

Authenticate a subscriber.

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
    "package": "Gold Package",
    "end_date": "2024-02-15 10:30:00",
    "download_speed": "50M",
    "upload_speed": "25M"
  }
}
```

### Accounting Endpoint

#### POST `/api/radius/accounting`

Record accounting data.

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

Get subscriber information.

**Response:**
```json
{
  "username": "user001",
  "full_name": "Ahmed Mohamed",
  "status": "active",
  "package": "Gold Package",
  "days_remaining": 25,
  "is_online": true,
  "total_data_usage": 150.5
}
```

---

## 📚 Documentation

- [README (Arabic)](README.md) - Complete documentation in Arabic
- [INSTALLATION](INSTALLATION.md) - Detailed installation guide
- [QUICK START](QUICK_START.md) - Get started in 5 minutes
- [FEATURES](FEATURES.md) - Complete feature list
- [COMMANDS](COMMANDS.md) - Useful commands
- [CHANGELOG](CHANGELOG.md) - Version history

---

## 🗂️ Project Structure

```
bakha-backend/
├── app/
│   ├── Http/Controllers/      # 8 Controllers
│   ├── Models/                # 10 Models
│   └── Middleware/            # 2 Middleware
├── database/
│   ├── migrations/            # 12 Migrations
│   └── seeders/               # 4 Seeders
├── routes/
│   ├── web.php               # Web Routes
│   └── api.php               # API Routes
├── resources/views/          # Frontend Views
├── public/                   # CSS & JS
└── config/                   # Configuration
```

---

## 🔐 Security

- Password Hashing (bcrypt)
- CSRF Protection
- SQL Injection Prevention
- XSS Protection
- Session Management
- Role-based Access Control

---

## 🚀 Deployment

### For Production

1. Set environment to production:
```env
APP_ENV=production
APP_DEBUG=false
```

2. Optimize:
```bash
composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

3. Enable HTTPS
4. Configure Firewall
5. Set up automated backups

---

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

### Guidelines
1. Fork the repository
2. Create your feature branch
3. Commit your changes
4. Push to the branch
5. Open a Pull Request

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 👥 Authors

- **Bakha Net Team** - *Initial work*

---

## 🙏 Acknowledgments

- Laravel Framework Team
- FreeRADIUS Community
- All contributors

---

## 📞 Support

- **Email:** support@bakhanet.com
- **Website:** www.bakhanet.com
- **GitHub:** [Issues](https://github.com/your-repo/bakha-backend/issues)

---

## 🎯 Roadmap

### Version 1.1.0
- [ ] Billing & Invoicing
- [ ] SMS Notifications
- [ ] Email Notifications
- [ ] Payment Gateway Integration

### Version 1.2.0
- [ ] Support Ticket System
- [ ] Live Chat
- [ ] Advanced Reports
- [ ] Customer Portal

### Version 1.3.0
- [ ] Multi-tenant Support
- [ ] Mobile Application
- [ ] Advanced Analytics
- [ ] API v2 with GraphQL

---

<div align="center">

**Made with ❤️ in Egypt**

**© 2026 Bakha Net. All rights reserved.**

</div>
