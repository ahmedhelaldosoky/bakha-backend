@extends('admin.layouts.app')

@section('title', 'تغيير IP النظام')

@section('content')
<div class="page-header">
    <h1 data-translate="changeIpTitle">تغيير IP النظام</h1>
    <p data-translate="changeIpDesc">تعديل إعدادات الشبكة لواجهة محددة على السيرفر</p>
</div>

@if(session('success'))
<div class="alert alert-success">
    <i class="fas fa-check-circle"></i>
    {{ session('success') }}
</div>
@endif

<div style="display: grid; grid-template-columns: 1fr 350px; gap: 30px;">
    <div class="form-section">
        <div class="step-header">
            <span class="step-number">1</span>
            <div>
                <h3>اختر الواجهة والإعدادات الجديدة</h3>
                <p>سيتم ملء الحقول تلقائياً بالإعدادات الحالية للواجهة المختارة</p>
            </div>
        </div>

        <form action="/admin/system/change-ip" method="POST">
            @csrf
            
            <div class="form-group">
                <label data-translate="networkInterface">واجهة الشبكة</label>
                <select name="interface" id="interface" onchange="loadInterfaceData()">
                    @foreach($interfaces ?? [['name' => 'enp0s3', 'ip' => '10.153.179.145/24', 'gateway' => '10.153.179.50']] as $iface)
                    <option value="{{ $iface['name'] }}" data-ip="{{ $iface['ip'] }}" data-gateway="{{ $iface['gateway'] }}">
                        {{ $iface['name'] }} (الحالي: {{ $iface['ip'] }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="step-header" style="margin-top: 30px;">
                <span class="step-number">2</span>
                <div>
                    <h3>أدخل الإعدادات الجديدة</h3>
                </div>
            </div>

            <div class="form-group">
                <label data-translate="newIpAddress">عنوان IP الجديد</label>
                <input type="text" name="ip_address" id="ip_address" placeholder="10.153.179.145">
            </div>

            <div class="form-group">
                <label data-translate="subnet">قناع الشبكة (Subnet)</label>
                <input type="number" name="subnet" id="subnet" value="24" min="1" max="32">
            </div>

            <div class="form-group">
                <label data-translate="gateway">البوابة (Gateway)</label>
                <input type="text" name="gateway" id="gateway" placeholder="10.153.179.50">
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-check"></i>
                <span data-translate="changeIpNow">تغيير IP الآن</span>
            </button>
        </form>
    </div>

    <div class="form-section">
        <h3 data-translate="operationSummary">ملخص العملية</h3>
        
        <div class="warning-box">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
                <strong>تحذير هام</strong>
                <p data-translate="ipChangeWarning">تغيير هذه الإعدادات سيؤدي إلى فقدان الاتصال بالخادم فوراً!</p>
                <p>تأكد من صحة البيانات ووجود وسيلة أخرى للوصول للسيرفر</p>
            </div>
        </div>

        <div class="summary-item">
            <span>الواجهة:</span>
            <span id="summaryInterface">enp0s3</span>
        </div>

        <div class="summary-item">
            <span data-translate="currentIp">الـ IP الحالي:</span>
            <span id="summaryCurrentIp">10.153.179.145/24</span>
        </div>

        <div class="summary-item">
            <span data-translate="newIp">الـ IP الجديد:</span>
            <span id="summaryNewIp">10.153.179.145/24</span>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function loadInterfaceData() {
    var select = document.getElementById('interface');
    var option = select.options[select.selectedIndex];
    var ip = option.getAttribute('data-ip');
    var gateway = option.getAttribute('data-gateway');
    
    var ipParts = ip.split('/');
    document.getElementById('ip_address').value = ipParts[0];
    document.getElementById('subnet').value = ipParts[1] || 24;
    document.getElementById('gateway').value = gateway;
    
    document.getElementById('summaryInterface').textContent = option.value;
    document.getElementById('summaryCurrentIp').textContent = ip;
    updateNewIpSummary();
}

function updateNewIpSummary() {
    var ip = document.getElementById('ip_address').value;
    var subnet = document.getElementById('subnet').value;
    document.getElementById('summaryNewIp').textContent = ip + '/' + subnet;
}

document.getElementById('ip_address').addEventListener('input', updateNewIpSummary);
document.getElementById('subnet').addEventListener('input', updateNewIpSummary);

// Load initial data
loadInterfaceData();
</script>
@endsection
