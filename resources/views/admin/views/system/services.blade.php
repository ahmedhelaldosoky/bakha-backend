@extends('admin.layouts.app')

@section('title', 'مراقبة الخدمات والنظام')

@section('content')
<div class="page-header">
    <h1 data-translate="servicesMonitoring">مراقبة الخدمات والنظام</h1>
    <p data-translate="servicesDesc">عرض حالة خدمات Supervisor و PM2 والتحكم في إجراءات الخادم</p>
</div>

<div class="services-actions" style="display: flex; gap: 15px; align-items: center; margin-bottom: 30px; flex-wrap: wrap;">
    <button class="btn btn-success" onclick="restartAllServices()">
        <i class="fas fa-redo"></i>
        <span data-translate="restartServices">إعادة تشغيل الخدمات</span>
    </button>
    <button class="btn btn-danger" onclick="stopAllServices()">
        <i class="fas fa-stop"></i>
        <span data-translate="stopAllServices">إيقاف كل الخدمات</span>
    </button>
    <span class="uptime-badge">
        <i class="fas fa-clock"></i>
        <span data-translate="serverUptime">وقت تشغيل الخادم:</span> {{ $uptime ?? '26 دقيقة' }}
    </span>
</div>

<!-- Public URL Section -->
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-link"></i> <span data-translate="publicUrl">رابط الوصول العام للنظام</span></h3>
    </div>
    <p style="color: var(--text-secondary); margin-bottom: 15px;" data-translate="publicUrlDesc">استخدم هذا الرابط للوصول إلى لوحة التحكم من أي مكان (يعتمد على خدمة Cloudflare)</p>
    <div class="url-box">
        <input type="text" value="http://your-domain.trycloudflare.com" readonly id="publicUrl">
        <button class="btn btn-primary" onclick="copyUrl()"><span data-translate="copy">نسخ</span></button>
    </div>
    <button class="btn btn-secondary btn-sm" style="margin-top: 15px;">
        <i class="fas fa-sync"></i>
        <span data-translate="updateUrl">تحديث الرابط (Cloudflare)</span>
    </button>
</div>

<!-- Danger Zone -->
<div class="card danger-zone">
    <div class="card-header">
        <h3><i class="fas fa-exclamation-triangle"></i> <span data-translate="dangerZone">إجراءات خطيرة (الخادم)</span></h3>
    </div>
    <div class="danger-warning">
        <i class="fas fa-exclamation-triangle"></i>
        <span data-translate="dangerWarning">تنبيه: هذه الأوامر تؤثر على الخادم بالكامل وستؤدي إلى انقطاع مؤقت للاتصال</span>
    </div>
    <div class="danger-buttons">
        <button class="btn btn-warning" onclick="stopServer()">
            <i class="fas fa-power-off"></i>
            <span data-translate="stopServer">إيقاف تشغيل الخادم</span>
        </button>
        <button class="btn btn-danger" onclick="restartServer()">
            <i class="fas fa-redo"></i>
            <span data-translate="restartServer">إعادة تشغيل الخادم</span>
        </button>
    </div>
</div>

<!-- Services Grid -->
<div class="services-grid">
    @foreach($services ?? [] as $service)
    <div class="service-card">
        <div class="service-header">
            <div class="service-icon">
                <i class="{{ $service['icon'] }}"></i>
            </div>
            <div class="service-info">
                <h4>{{ $service['name'] }}</h4>
                <p>{{ $service['description'] }}</p>
            </div>
        </div>
        <div class="service-status">
            <span class="status-label">الحالة:</span>
            <span class="status-badge status-{{ $service['status'] }}">
                {{ strtoupper($service['status']) }}
            </span>
        </div>
        @if($service['pid'])
        <div class="service-details">
            <span>pid {{ $service['pid'] }}, uptime {{ $service['uptime'] }}</span>
        </div>
        @endif
        <div class="service-actions">
            @if($service['status'] !== 'online')
            <button class="btn-action btn-restart" onclick="restartService('{{ $service['name'] }}')">
                <i class="fas fa-redo"></i> <span data-translate="restart">إعادة تشغيل</span>
            </button>
            <button class="btn-action btn-stop" onclick="stopService('{{ $service['name'] }}')">
                <i class="fas fa-stop"></i> <span data-translate="stop">إيقاف</span>
            </button>
            @endif
        </div>
    </div>
    @endforeach
</div>
@endsection

@section('scripts')
<script>
function copyUrl() {
    var input = document.getElementById('publicUrl');
    input.select();
    document.execCommand('copy');
    showToast('تم نسخ الرابط', 'success');
}

function restartService(name) {
    if(confirm('هل تريد إعادة تشغيل ' + name + '؟')) {
        showToast('تم إعادة تشغيل الخدمة', 'success');
    }
}

function stopService(name) {
    if(confirm('هل تريد إيقاف ' + name + '؟')) {
        showToast('تم إيقاف الخدمة', 'success');
    }
}

function restartAllServices() {
    if(confirm('هل تريد إعادة تشغيل كل الخدمات؟')) {
        showToast('تم إعادة تشغيل كل الخدمات', 'success');
    }
}

function stopAllServices() {
    if(confirm('هل تريد إيقاف كل الخدمات؟')) {
        showToast('تم إيقاف كل الخدمات', 'success');
    }
}

function stopServer() {
    if(confirm('تحذير: سيتم إيقاف الخادم بالكامل. هل أنت متأكد؟')) {
        showToast('جاري إيقاف الخادم...', 'warning');
    }
}

function restartServer() {
    if(confirm('تحذير: سيتم إعادة تشغيل الخادم. هل أنت متأكد؟')) {
        showToast('جاري إعادة تشغيل الخادم...', 'warning');
    }
}
</script>
@endsection
