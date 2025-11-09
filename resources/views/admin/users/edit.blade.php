@extends('admin.layouts.app')

@section('title', 'แก้ไขผู้ใช้')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-user-edit me-2"></i>แก้ไขผู้ใช้: {{ $user->name }}
                    </h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <!-- รูปโปรไฟล์ -->
                        <div class="mb-3 text-center">
                            <label class="form-label">รูปโปรไฟล์</label>
                            <div class="mb-3">
                                <div id="preview-container" class="mb-3">
                                    @if($user->avatar)
                                        <img src="{{ $user->avatar }}" alt="{{ $user->name }}" 
                                             class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover;">
                                    @else
                                        <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center" 
                                             style="width: 100px; height: 100px;">
                                            <i class="fas fa-user fa-2x text-white"></i>
                                        </div>
                                    @endif
                                </div>
                                <input type="file" class="form-control @error('avatar') is-invalid @enderror" 
                                       id="avatar" name="avatar" accept="image/*" onchange="previewImage(this)">
                                <div class="form-text">รองรับไฟล์ JPG, PNG, GIF (ไม่เกิน 2MB)</div>
                            </div>
                            @error('avatar')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- ชื่อ -->
                        <div class="mb-3">
                            <label for="name" class="form-label">ชื่อ <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- อีเมล -->
                        <div class="mb-3">
                            <label for="email" class="form-label">อีเมล <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- รหัสผ่าน (แสดงเฉพาะผู้ดูแลระบบ) -->
                        <div class="mb-3" id="password-section" style="display: {{ old('role', $user->role) === 'admin' ? 'block' : 'none' }};">
                            <label for="password" class="form-label">รหัสผ่านใหม่</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="password" name="password">
                            <div class="form-text">เว้นว่างไว้หากไม่ต้องการเปลี่ยนรหัสผ่าน</div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- ยืนยันรหัสผ่าน (แสดงเฉพาะผู้ดูแลระบบ) -->
                        <div class="mb-3" id="password-confirmation-section" style="display: {{ old('role', $user->role) === 'admin' ? 'block' : 'none' }};">
                            <label for="password_confirmation" class="form-label">ยืนยันรหัสผ่านใหม่</label>
                            <input type="password" class="form-control" 
                                   id="password_confirmation" name="password_confirmation">
                        </div>

                        <!-- สิทธิ์ -->
                        <div class="mb-3">
                            <label for="role" class="form-label">สิทธิ์ <span class="text-danger">*</span></label>
                            <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required onchange="togglePasswordFields()">
                                <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>ครู</option>
                                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>ผู้ดูแลระบบ</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>ยกเลิก
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>บันทึก
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewImage(input) {
    const previewContainer = document.getElementById('preview-container');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            previewContainer.innerHTML = `
                <img src="${e.target.result}" class="rounded-circle" 
                     style="width: 100px; height: 100px; object-fit: cover;">
            `;
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

function togglePasswordFields() {
    const roleSelect = document.getElementById('role');
    const passwordSection = document.getElementById('password-section');
    const passwordConfirmationSection = document.getElementById('password-confirmation-section');
    const passwordInput = document.getElementById('password');
    const passwordConfirmationInput = document.getElementById('password_confirmation');
    
    if (roleSelect.value === 'admin') {
        passwordSection.style.display = 'block';
        passwordConfirmationSection.style.display = 'block';
    } else {
        passwordSection.style.display = 'none';
        passwordConfirmationSection.style.display = 'none';
        // ล้างค่ารหัสผ่านเมื่อซ่อน
        passwordInput.value = '';
        passwordConfirmationInput.value = '';
    }
}
</script>
@endpush