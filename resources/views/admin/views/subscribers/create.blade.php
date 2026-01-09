@extends('admin.layouts.app')

@section('title', 'إضافة مشترك جديد')

@section('content')
<div class="page-header">
    <h1 data-translate="addSubscriberTitle">إضافة مشترك جديد</h1>
    <p data-translate="addSubscriberDesc">أدخل بيانات المشترك الجديد واختر باقته الأولى.</p>
</div>

<form action="/admin/subscribers" method="POST">
    @csrf
    
    <div class="form-container">
        <div class="form-main">
            <!-- Basic Info -->
            <div class="form-section">
                <h3><i class="fas fa-user" style="color: #0984e3;"></i> <span data-translate="basicInfo">المعلومات الأساسية</span></h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label data-translate="subscriberName">اسم المشترك</label>
                        <input type="text" name="name" required data-translate-placeholder="fullName" placeholder="الاسم كاملاً">
                    </div>
                    <div class="form-group">
                        <label data-translate="phone">رقم الهاتف</label>
                        <input type="tel" name="phone" placeholder="01xxxxxxxxx">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label data-translate="username">اسم المستخدم</label>
                        <input type="text" name="username" required placeholder="username">
                    </div>
                    <div class="form-group">
                        <label data-translate="password">كلمة المرور</label>
                        <input type="password" name="password" required placeholder="••••••••">
                    </div>
                </div>
                
                <div class="form-group">
                    <label data-translate="address">العنوان</label>
                    <textarea name="address" rows="2" placeholder="العنوان التفصيلي"></textarea>
                </div>
            </div>
            
            <!-- Subscription Settings -->
            <div class="form-section">
                <h3><i class="fas fa-gem" style="color: #6c5ce7;"></i> <span data-translate="subscriptionSettings">إعدادات الاشتراك</span></h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label data-translate="selectPackage">اختر الباقة</label>
                        <select name="package_id" required>
                            <option value="">-- اختر الباقة --</option>
                            @foreach($packages ?? [] as $package)
                            <option value="{{ $package->id }}">{{ $package->name }} - {{ $package->price }} ج.م</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label data-translate="initialBalance">رصيد افتتاحي</label>
                        <input type="number" name="balance" value="0" min="0">
                    </div>
                </div>
            </div>
            
            <!-- Session Settings -->
            <div class="form-section">
                <h3><i class="fas fa-laptop" style="color: #00b894;"></i> <span data-translate="sessionSettings">إعدادات الجلسات</span></h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label data-translate="simultaneousSessions">عدد الجلسات المتزامنة</label>
                        <input type="number" name="simultaneous_sessions" value="1" min="1" max="10">
                    </div>
                    <div class="form-group">
                        <label data-translate="macBinding">قفل الماك أدرس</label>
                        <select name="mac_binding">
                            <option value="0">لا</option>
                            <option value="1">نعم</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar Summary -->
        <div class="form-sidebar">
            <div class="form-section">
                <h3><i class="fas fa-calculator" style="color: #fdcb6e;"></i> <span data-translate="financialSummary">الملخص المالي</span></h3>
                
                <div class="summary-item">
                    <span>سعر الباقة:</span>
                    <span id="packagePrice">0 ج.م</span>
                </div>
                <div class="summary-item">
                    <span>الرصيد الافتتاحي:</span>
                    <span id="initialBalance">0 ج.م</span>
                </div>
                <div class="summary-item" style="font-weight: bold; border-top: 2px solid var(--border-color); padding-top: 15px;">
                    <span>الإجمالي:</span>
                    <span id="totalAmount" style="color: var(--success-color);">0 ج.م</span>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-user-plus"></i>
                <span data-translate="createSubscriber">إنشاء المشترك</span>
            </button>
            
            <a href="/admin/subscribers" class="btn btn-secondary btn-block" style="margin-top: 10px;">
                <i class="fas fa-times"></i>
                <span data-translate="cancel">إلغاء</span>
            </a>
        </div>
    </div>
</form>
@endsection
