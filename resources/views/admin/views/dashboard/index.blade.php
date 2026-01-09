@extends('admin.layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
<div class="page-header">
    <h1 data-translate="dashboardTitle">لوحة التحكم</h1>
    <p data-translate="dashboardDesc">نظرة عامة وشاملة على أداء النظام والسيرفر.</p>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <h3 data-translate="totalSubscribers">إجمالي المشتركين</h3>
            <div class="number">{{ $totalSubscribers ?? 0 }}</div>
        </div>
        <div class="stat-icon blue">
            <i class="fas fa-users"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3 data-translate="onlineNow">المتصلون الآن</h3>
            <div class="number">{{ $onlineNow ?? 0 }}</div>
        </div>
        <div class="stat-icon green">
            <i class="fas fa-wifi"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3 data-translate="expiringSoon">تنتهي قريباً</h3>
            <div class="number">{{ $expiringSoon ?? 0 }}</div>
        </div>
        <div class="stat-icon yellow">
            <i class="fas fa-clock"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3 data-translate="expiredSubscriptions">اشتراكات منتهية</h3>
            <div class="number">{{ $expired ?? 0 }}</div>
        </div>
        <div class="stat-icon red">
            <i class="fas fa-user-times"></i>
        </div>
    </div>
</div>

<!-- Network Activity Chart -->
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-chart-line"></i> <span data-translate="networkActivity">نشاط الشبكة</span></h3>
    </div>
    <div id="networkChart" style="height: 300px; display: flex; align-items: center; justify-content: center; color: var(--text-muted);">
        <p>الرسم البياني سيظهر هنا</p>
    </div>
</div>
@endsection
