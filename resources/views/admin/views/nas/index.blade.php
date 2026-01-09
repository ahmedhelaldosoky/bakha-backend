@extends('admin.layouts.app')

@section('title', 'إدارة أجهزة الشبكة (NAS)')

@section('content')
<div class="page-header-flex">
    <h1 data-translate="nasManagement">إدارة أجهزة الشبكة (NAS)</h1>
    <button class="btn btn-primary" onclick="openModal()">
        <i class="fas fa-plus"></i>
        <span data-translate="addNewDevice">إضافة جهاز جديد</span>
    </button>
</div>

@if(session('success'))
<div class="alert alert-success">
    <i class="fas fa-check-circle"></i>
    {{ session('success') }}
</div>
@endif

<!-- Add/Edit Modal -->
<div id="nasModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle" data-translate="addDevice">إضافة جهاز</h3>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <form id="nasForm" method="POST" action="/admin/nas">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            
            <div class="form-row">
                <div class="form-group">
                    <label data-translate="ipAddress">IP Address (nasname)</label>
                    <input type="text" name="nasname" id="nasname" required placeholder="192.168.1.1">
                </div>
                <div class="form-group">
                    <label data-translate="shortname">اسم مختصر (اختياري)</label>
                    <input type="text" name="shortname" id="shortname" placeholder="Router-1">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label data-translate="secret">كلمة السر (Secret)</label>
                    <input type="text" name="secret" id="secret" required placeholder="radius_secret">
                </div>
                <div class="form-group">
                    <label data-translate="ports">Ports (اختياري)</label>
                    <input type="number" name="ports" id="ports" placeholder="0">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label data-translate="deviceType">النوع</label>
                    <select name="type" id="type">
                        <option value="other">Other</option>
                        <option value="mikrotik">Mikrotik</option>
                        <option value="cisco">Cisco</option>
                    </select>
                </div>
                <div class="form-group">
                    <label data-translate="coaPort">CoA Port (للميكروتك)</label>
                    <input type="number" name="coa_port" id="coa_port" value="3799" placeholder="3799">
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    <span data-translate="save">حفظ</span>
                </button>
                <button type="button" class="btn btn-secondary" onclick="closeModal()" data-translate="cancel">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<!-- Devices Table -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th data-translate="ipAddress">IP ADDRESS</th>
                <th data-translate="shortname">اسم مختصر</th>
                <th data-translate="connectedUsers">المتصلون</th>
                <th data-translate="dailyUsage">استهلاك اليوم</th>
                <th data-translate="monthlyUsage">استهلاك الشهر</th>
                <th data-translate="statusAndLoss">الحالة والفقد</th>
                <th data-translate="deviceType">النوع</th>
                <th data-translate="actions">إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($devices ?? [] as $device)
            <tr>
                <td><strong>{{ $device->nasname }}</strong></td>
                <td>{{ $device->shortname ?? '-' }}</td>
                <td><span class="badge badge-info">0</span></td>
                <td>0 MB</td>
                <td>0 GB</td>
                <td><span class="status-badge status-active">متصل</span></td>
                <td>
                    <span class="device-type {{ $device->type }}">
                        {{ ucfirst($device->type) }}
                    </span>
                </td>
                <td>
                    <div class="action-btns">
                        <button class="action-btn edit" onclick="editDevice({{ json_encode($device) }})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form action="/admin/nas/{{ $device->id }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn delete" onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="empty-state">
                    <i class="fas fa-server"></i>
                    <p data-translate="noDevices">لم يتم إضافة أي أجهزة شبكة بعد.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@section('scripts')
<script>
function openModal() {
    document.getElementById('nasModal').style.display = 'flex';
    document.getElementById('modalTitle').textContent = 'إضافة جهاز جديد';
    document.getElementById('nasForm').action = '/admin/nas';
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('nasForm').reset();
}

function closeModal() {
    document.getElementById('nasModal').style.display = 'none';
}

function editDevice(device) {
    document.getElementById('nasModal').style.display = 'flex';
    document.getElementById('modalTitle').textContent = 'تعديل جهاز';
    document.getElementById('nasForm').action = '/admin/nas/' + device.id;
    document.getElementById('formMethod').value = 'PUT';
    
    document.getElementById('nasname').value = device.nasname || '';
    document.getElementById('shortname').value = device.shortname || '';
    document.getElementById('secret').value = device.secret || '';
    document.getElementById('ports').value = device.ports || '';
    document.getElementById('type').value = device.type || 'other';
    document.getElementById('coa_port').value = device.coa_port || 3799;
}

document.getElementById('nasModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>
@endsection
