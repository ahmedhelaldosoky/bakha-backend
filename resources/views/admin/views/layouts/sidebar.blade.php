<aside class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <span class="bakha">BAKHA</span><span class="dot">.</span><span class="net">NET</span>
        </div>
    </div>
    
    <nav class="sidebar-menu">
        <!-- الرئيسية -->
        <div class="menu-category" data-translate="home">الرئيسية</div>
        <a href="/admin/dashboard" class="menu-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i>
            <span data-translate="dashboard">لوحة التحكم</span>
        </a>

        <!-- المشتركين -->
        <div class="menu-category" data-translate="subscribersMenu">المشتركين</div>
        
        <div class="menu-dropdown {{ request()->is('admin/subscribers*') ? 'open' : '' }}">
            <div class="dropdown-header" onclick="toggleDropdown(this)">
                <div class="dropdown-title">
                    <i class="fas fa-users"></i>
                    <span data-translate="subscribers">المشتركون</span>
                </div>
                <span class="dropdown-icon">+</span>
            </div>
            <div class="dropdown-content">
                <a href="/admin/subscribers" data-translate="viewAllSubscribers">عرض كل المشتركين</a>
                <a href="/admin/subscribers/create" data-translate="addNewSubscriber">إضافة مشترك جديد</a>
            </div>
        </div>

        <div class="menu-dropdown {{ request()->is('admin/packages*') ? 'open' : '' }}">
            <div class="dropdown-header" onclick="toggleDropdown(this)">
                <div class="dropdown-title">
                    <i class="fas fa-gem"></i>
                    <span data-translate="packages">الباقات</span>
                </div>
                <span class="dropdown-icon">+</span>
            </div>
            <div class="dropdown-content">
                <a href="/admin/packages" data-translate="viewAllPackages">عرض كل الباقات</a>
                <a href="/admin/packages/create" data-translate="addNewPackage">إضافة باقة جديدة</a>
                <a href="/admin/speed-control" data-translate="speedControl">التحكم في السرعات</a>
                <a href="/admin/consumption" data-translate="consumptionChallenge">تحدي الاستهلاك</a>
            </div>
        </div>

        <!-- إدارة الكروت -->
        <div class="menu-category" data-translate="cardsMenu">إدارة الكروت</div>
        
        <div class="menu-dropdown {{ request()->is('admin/cards*') ? 'open' : '' }}">
            <div class="dropdown-header" onclick="toggleDropdown(this)">
                <div class="dropdown-title">
                    <i class="fas fa-credit-card"></i>
                    <span data-translate="cards">الكروت</span>
                </div>
                <span class="dropdown-icon">+</span>
            </div>
            <div class="dropdown-content">
                <a href="/admin/cards" data-translate="viewAllCards">عرض كل الكروت</a>
                <a href="/admin/cards/generate" data-translate="generateCards">توليد كروت جديدة</a>
            </div>
        </div>

        <!-- المدفوعات -->
        <div class="menu-category" data-translate="paymentsMenu">المدفوعات</div>
        <a href="/admin/payments" class="menu-item {{ request()->is('admin/payments') ? 'active' : '' }}">
            <i class="fas fa-file-invoice-dollar"></i>
            <span data-translate="payments">سجل المدفوعات</span>
        </a>
        <a href="/admin/payment-settings" class="menu-item {{ request()->is('admin/payment-settings') ? 'active' : '' }}">
            <i class="fas fa-cog"></i>
            <span data-translate="paymentSettings">إعدادات الدفع</span>
        </a>

        <!-- الشبكة -->
        <div class="menu-category" data-translate="network">الشبكة</div>
        <a href="/admin/devices" class="menu-item {{ request()->is('admin/devices') ? 'active' : '' }}">
            <i class="fas fa-network-wired"></i>
            <span data-translate="devices">أجهزة الشبكة</span>
        </a>
        <a href="/admin/nas" class="menu-item {{ request()->is('admin/nas') ? 'active' : '' }}">
            <i class="fas fa-server"></i>
            <span data-translate="nas">سيرفرات Radius (NAS)</span>
        </a>
        <a href="/admin/ip-pools" class="menu-item {{ request()->is('admin/ip-pools') ? 'active' : '' }}">
            <i class="fas fa-layer-group"></i>
            <span data-translate="ipPools">مجمعات IP</span>
        </a>

        <!-- النظام -->
        <div class="menu-category" data-translate="systemMenu">النظام</div>
        
        <div class="menu-dropdown {{ request()->is('admin/admins*') ? 'open' : '' }}">
            <div class="dropdown-header" onclick="toggleDropdown(this)">
                <div class="dropdown-title">
                    <i class="fas fa-user-shield"></i>
                    <span data-translate="admins">إدارة المديرين</span>
                </div>
                <span class="dropdown-icon">+</span>
            </div>
            <div class="dropdown-content">
                <a href="/admin/admins" data-translate="viewAllAdmins">عرض كل المديرين</a>
                <a href="/admin/admins/create" data-translate="addNewAdmin">إضافة مدير جديد</a>
            </div>
        </div>

        <div class="menu-dropdown {{ request()->is('admin/system*') ? 'open' : '' }}">
            <div class="dropdown-header" onclick="toggleDropdown(this)">
                <div class="dropdown-title">
                    <i class="fas fa-cogs"></i>
                    <span data-translate="systemManagement">إدارة النظام</span>
                </div>
                <span class="dropdown-icon">+</span>
            </div>
            <div class="dropdown-content">
                <a href="/admin/system/services" data-translate="servicesStatus">حالة الخدمات</a>
                <a href="/admin/system/change-ip" data-translate="changeIp">تغيير IP النظام</a>
                <a href="/admin/system/packages" data-translate="systemPackages">إدارة حزم النظام</a>
                <a href="/admin/system/updates" data-translate="updates">التحديثات</a>
                <a href="/admin/system/migration" data-translate="migration">إدارة ترحيل النظام</a>
            </div>
        </div>

        <div class="menu-dropdown {{ request()->is('admin/backup*') ? 'open' : '' }}">
            <div class="dropdown-header" onclick="toggleDropdown(this)">
                <div class="dropdown-title">
                    <i class="fas fa-database"></i>
                    <span data-translate="backup">النسخ الاحتياطي</span>
                </div>
                <span class="dropdown-icon">+</span>
            </div>
            <div class="dropdown-content">
                <a href="/admin/backup" data-translate="createBackup">إنشاء نسخة</a>
                <a href="/admin/backup/restore" data-translate="restoreBackup">استعادة نسخة</a>
            </div>
        </div>

        <div class="menu-dropdown {{ request()->is('admin/settings*') ? 'open' : '' }}">
            <div class="dropdown-header" onclick="toggleDropdown(this)">
                <div class="dropdown-title">
                    <i class="fas fa-sliders-h"></i>
                    <span data-translate="settings">الإعدادات</span>
                </div>
                <span class="dropdown-icon">+</span>
            </div>
            <div class="dropdown-content">
                <a href="/admin/settings" data-translate="generalSettings">الإعدادات العامة</a>
            </div>
        </div>

        <!-- السجلات والتقارير -->
        <div class="menu-category" data-translate="reportsMenu">السجلات والتقارير</div>
        
        <a href="/admin/subscribers/archive" class="menu-item">
            <i class="fas fa-archive"></i>
            <span>أرشيف المشتركين</span>
        </a>
        
        <div class="menu-dropdown {{ request()->is('admin/reports*') ? 'open' : '' }}">
            <div class="dropdown-header" onclick="toggleDropdown(this)">
                <div class="dropdown-title">
                    <i class="fas fa-chart-bar"></i>
                    <span data-translate="reports">التقارير</span>
                </div>
                <span class="dropdown-icon">+</span>
            </div>
            <div class="dropdown-content">
                <a href="/admin/reports" data-translate="reports">التقارير</a>
            </div>
        </div>

        <!-- الحساب -->
        <div class="menu-category" data-translate="account">الحساب</div>
        <a href="/admin/logout" class="menu-item">
            <i class="fas fa-sign-out-alt"></i>
            <span data-translate="logout">تسجيل الخروج</span>
        </a>
    </nav>
</aside>
