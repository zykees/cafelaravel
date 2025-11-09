@extends('admin.layouts.app')

@section('title', 'จัดการผู้ใช้')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-users me-2"></i>จัดการผู้ใช้
                    </h4>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>เพิ่มผู้ใช้ใหม่
                    </a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- ฟอร์มค้นหาและกรอง -->
                    <form method="GET" class="row g-3 mb-4">
                        <div class="col-md-4">
                            <input type="text" class="form-control" name="search" 
                                   placeholder="ค้นหาชื่อหรืออีเมล..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="role" class="form-select">
                                <option value="">ทุกสิทธิ์</option>
                                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>ผู้ดูแลระบบ</option>
                                <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>ครู</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-outline-primary w-100">
                                <i class="fas fa-search me-1"></i>ค้นหา
                            </button>
                        </div>
                        <div class="col-md-2">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-times me-1"></i>ล้าง
                            </a>
                        </div>
                    </form>

                    <!-- ตารางผู้ใช้ -->
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>รูปโปรไฟล์</th>
                                    <th>ชื่อ</th>
                                    <th>อีเมล</th>
                                    <th>สิทธิ์</th>
                                    <th>สถานะ</th>
                                    <th>วันที่สมัคร</th>
                                    <th>จัดการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                <tr>
                                    <td>
                                        @if($user->avatar)
                                            <img src="{{ $user->avatar }}" alt="{{ $user->name }}" 
                                                 class="rounded-circle" width="40" height="40" style="object-fit: cover;">
                                        @else
                                            <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" 
                                                 style="width: 40px; height: 40px;">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $user->name }}</strong>
                                        @php
                                            $currentUserId = null;
                                            if (Auth::guard('admin')->check()) {
                                                // ถ้าเป็น admin guard ให้เช็คจาก email
                                                $currentUserId = Auth::guard('admin')->user()->email === $user->email ? $user->id : null;
                                            } elseif (Auth::check()) {
                                                // ถ้าเป็น user guard ให้เช็คจาก ID
                                                $currentUserId = Auth::user()->id === $user->id ? $user->id : null;
                                            }
                                        @endphp
                                        @if($currentUserId === $user->id)
                                            <span class="badge bg-info ms-1">คุณ</span>
                                        @endif
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @if($user->role === 'admin')
                                            <span class="badge bg-danger">ผู้ดูแลระบบ</span>
                                        @else
                                            <span class="badge bg-primary">ครู</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input toggle-status" type="checkbox" 
                                                   data-user-id="{{ $user->id }}"
                                                   {{ ($user->is_active ?? true) ? 'checked' : '' }}
                                                   {{ $currentUserId === $user->id ? 'disabled' : '' }}>
                                            <label class="form-check-label">
                                                {{ ($user->is_active ?? true) ? 'เปิดใช้งาน' : 'ปิดใช้งาน' }}
                                            </label>
                                        </div>
                                    </td>
                                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.users.show', $user) }}" 
                                               class="btn btn-outline-info btn-sm" title="ดูรายละเอียด">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.users.edit', $user) }}" 
                                               class="btn btn-outline-warning btn-sm" title="แก้ไข">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if($currentUserId !== $user->id)
                                            <button type="button" class="btn btn-outline-danger btn-sm" 
                                                    onclick="deleteUser({{ $user->id }})" title="ลบ">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">ไม่พบข้อมูลผู้ใช้</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal ยืนยันการลบ -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ยืนยันการลบ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                คุณแน่ใจหรือไม่ที่ต้องการลบผู้ใช้นี้? การดำเนินการนี้ไม่สามารถยกเลิกได้
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">ลบ</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Toggle สถานะผู้ใช้
document.querySelectorAll('.toggle-status').forEach(toggle => {
    toggle.addEventListener('change', function() {
        const userId = this.dataset.userId;
        
        fetch(`/admin/users/${userId}/toggle`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // อัพเดท label
                const label = this.nextElementSibling;
                label.textContent = data.is_active ? 'เปิดใช้งาน' : 'ปิดใช้งาน';
                
                // แสดงข้อความสำเร็จ
                showAlert('success', data.message);
            } else {
                // ย้อนกลับ checkbox
                this.checked = !this.checked;
                showAlert('error', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            this.checked = !this.checked;
            showAlert('error', 'เกิดข้อผิดพลาด');
        });
    });
});

// ฟังก์ชันลบผู้ใช้
function deleteUser(userId) {
    const deleteForm = document.getElementById('deleteForm');
    deleteForm.action = `/admin/users/${userId}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// ฟังก์ชันแสดงข้อความแจ้งเตือน
function showAlert(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const cardBody = document.querySelector('.card-body');
    cardBody.insertBefore(alertDiv, cardBody.firstChild);
    
    // ลบ alert หลัง 5 วินาที
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}
</script>
@endpush