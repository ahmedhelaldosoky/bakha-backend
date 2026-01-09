@extends('admin.layouts.app')

@section('title', 'مجمعات IP')

@section('content')
<div class="page-header-flex">
    <h1 data-translate="ipPoolsTitle">مجمعات IP</h1>
    <button class="btn btn-primary" onclick="openPoolModal()">
        <i class="fas fa-plus"></i>
        <span data-translate="addNewPool">إضافة Pool جديد</span>
    </button>
</div>

@if(session('success'))
<div class="alert alert-success">
    <i class="fas fa-check-circle"></i>
    {{ session('success') }}
</div>
@endif

<!-- Add/Edit Modal -->
<div id="poolModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="poolModalTitle">إضافة Pool جديد</h3>
            <button class="modal-close" onclick="closePoolModal()">&times;</button>
        </div>
        <form id="poolForm" method="POST" action="/admin/ip-pools">
            @csrf
            <input type="hidden" name="_method" id="poolFormMethod" value="POST">
            
            <div class="form-group">
                <label data-translate="poolName">اسم Pool</label>
                <input type="text" name="name" id="poolName" required placeholder="مثال: hotspot-pool">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label data-translate="poolStart">بداية النطاق</label>
                    <input type="text" name="pool_start" id="poolStart" required placeholder="192.168.1.100">
                </div>
                <div class="form-group">
                    <label data-translate="poolEnd">نهاية النطاق</label>
                    <input type="text" name="pool_end" id="poolEnd" required placeholder="192.168.1.200">
                </div>
            </div>
            
            <div class="form-group">
                <label data-translate="description">الوصف (اختياري)</label>
                <textarea name="description" id="poolDescription" rows="2" placeholder="وصف لـ Pool"></textarea>
            </div>
            
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    <span data-translate="save">حفظ</span>
                </button>
                <button type="button" class="btn btn-secondary" onclick="closePoolModal()" data-translate="cancel">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<!-- Pools Table -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th data-translate="poolName">اسم Pool</th>
                <th data-translate="ipRange">نطاق IP</th>
                <th data-translate="totalIps">عدد العناوين</th>
                <th data-translate="usedIps">المستخدم</th>
                <th data-translate="availableIps">المتاح</th>
                <th data-translate="actions">إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pools ?? [] as $index => $pool)
            @php
                $start = ip2long($pool->pool_start);
                $end = ip2long($pool->pool_end);
                $total = $end - $start + 1;
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $pool->name }}</strong></td>
                <td>{{ $pool->pool_start }} - {{ $pool->pool_end }}</td>
                <td>{{ number_format($total) }}</td>
                <td><span class="badge badge-warning">0</span></td>
                <td><span class="badge badge-success">{{ number_format($total) }}</span></td>
                <td>
                    <div class="action-btns">
                        <button class="action-btn edit" onclick="editPool({{ json_encode($pool) }})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form action="/admin/ip-pools/{{ $pool->id }}" method="POST" style="display: inline;">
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
                <td colspan="7" class="empty-state">
                    <i class="fas fa-layer-group"></i>
                    <p data-translate="noPools">لم يتم إضافة أي IP Pools بعد.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@section('scripts')
<script>
function openPoolModal() {
    document.getElementById('poolModal').style.display = 'flex';
    document.getElementById('poolModalTitle').textContent = 'إضافة Pool جديد';
    document.getElementById('poolForm').action = '/admin/ip-pools';
    document.getElementById('poolFormMethod').value = 'POST';
    document.getElementById('poolForm').reset();
}

function closePoolModal() {
    document.getElementById('poolModal').style.display = 'none';
}

function editPool(pool) {
    document.getElementById('poolModal').style.display = 'flex';
    document.getElementById('poolModalTitle').textContent = 'تعديل Pool';
    document.getElementById('poolForm').action = '/admin/ip-pools/' + pool.id;
    document.getElementById('poolFormMethod').value = 'PUT';
    
    document.getElementById('poolName').value = pool.name || '';
    document.getElementById('poolStart').value = pool.pool_start || '';
    document.getElementById('poolEnd').value = pool.pool_end || '';
    document.getElementById('poolDescription').value = pool.description || '';
}

document.getElementById('poolModal').addEventListener('click', function(e) {
    if (e.target === this) closePoolModal();
});
</script>
@endsection
