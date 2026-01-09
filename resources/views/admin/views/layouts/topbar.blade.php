<div class="top-bar">
    <a href="/admin/subscribers/create" class="btn-add">
        <i class="fas fa-user-plus"></i>
        <span data-translate="addSubscriber">إضافة مشترك جديد</span>
    </a>
    
    <div class="top-bar-right">
        <!-- Messages -->
        <button class="top-bar-icon" title="الرسائل">
            <i class="fas fa-envelope"></i>
        </button>
        
        <!-- Notifications -->
        <button class="top-bar-icon" title="الإشعارات">
            <i class="fas fa-bell"></i>
        </button>
        
        <!-- Theme Toggle -->
        <div class="theme-toggle" onclick="toggleTheme()" title="تغيير المظهر">
            <div class="toggle-ball"></div>
        </div>
        
        <!-- Language Switcher -->
        <div class="lang-switcher">
            <button class="lang-btn" data-lang="en" onclick="setLanguage('en')">EN</button>
            <button class="lang-btn active" data-lang="ar" onclick="setLanguage('ar')">ع</button>
        </div>
    </div>
</div>
