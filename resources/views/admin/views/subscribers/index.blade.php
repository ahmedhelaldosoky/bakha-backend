@extends('admin.layouts.app')

@section('title', 'قائمة المشتركين')

@section('content')
<div class="page-header-flex">
    <div>
        <h1 data-translate="subscribersList">قائمة المشتركين</h1>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="#" class="btn btn-secondary">
            <i class="fas fa-file-invoice"></i>
            <span data-translate="invoices">الفواتير</span>
        </a>
        <a href="/admin/subscribers/create" class="btn btn-primary">
            <i class="fas fa-user-plus"></i>
            <span data-translate="addSubscriber">إضافة مشترك</span>
        </a>
    </div>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <h3 data-translate="totalActive">إجمالي النشطين</h3>
            <div class="number">{{ $totalActive ?? 0 }}</div>
        </div>
        <div class="stat-icon blue">
            <i class="fas fa-users"></i>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-info">
            <h3 data-translate="connectedNow">متصل حالياً</h3>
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
            <h3 data-translate="totalDisabled">إجمالي المعطلين</h3>
            <div class="number">{{ $totalDisabled ?? 0 }}</div>
        </div>
        <div class="stat-icon red">
            <i class="fas fa-user-slash"></i>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="filter-bar">
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" data-translate-placeholder="searchPlaceholder" placeholder="ابحث بالاسم، اسم المستخدم، أو رقم الهاتف...">
    </div>
    <button class="filter-btn">
        <i class="fas fa-filter"></i>
        <span data-translate="filter">فلترة</span>
    </button>
    <button class="filter-btn">
        <i class="fas fa-columns"></i>
        <span data-translate="columns">الأعمدة</span>
    </button>
</div>

<!-- Subscribers Table -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th><input type="checkbox"></th>
                <th data-translate="subscriber">المشترك</th>
                <th data-translate="manager">المدير</th>
                <th data-translate="status">الحالة</th>
                <th data-translate="package">الباقة</th>
                <th data-translate="balance">الرصيد</th>
                <th data-translate="expiry">الانتهاء</th>
                <th data-translate="actions">إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($subscribers ?? [] as $subscriber)
            <tr>
                <td><input type="checkbox"></td>
                <td>
                    <strong>{{ $subscriber->name }}</strong>
                    <br><small style="color: var(--text-muted);">{{ $subscriber->username }}</small>
                </td>
                <td>{{ $subscriber->manager ?? 'Admin' }}</td>
                <td>
                    <span class="status-badge status-{{ $subscriber->status ?? 'active' }}">
                        {{ $subscriber->status ?? 'نشط' }}
                    </span>
                </td>
                <td>{{ $subscriber->package->name ?? '-' }}</td>
                <td>{{ number_format($subscriber->balance ?? 0) }} ج.م</td>
                <td>{{ $subscriber->expiry_date ?? '-' }}</td>
                <td>
                    <div class="action-btns">
                        <button class="action-btn view"><i class="fas fa-eye"></i></button>
                        <button class="action-btn edit"><i class="fas fa-edit"></i></button>
                        <button class="action-btn delete"><i class="fas fa-trash"></i></button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="empty-state">
                    <i class="fas fa-users"></i>
                    <p data-translate="noSubscribers">لا يوجد مشتركين لعرضهم.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
