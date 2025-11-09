@extends('frontend.layouts.app')

@section('title', 'แก้ไขโปรไฟล์')

@push('styles')
<style>
.profile-edit-container {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: calc(100vh - 200px);
    padding: 2rem 0;
}

.card-fun {
    background: white;
    border: none;
    border-radius: var(--radius-lg);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    transition: all 0.3s ease;
}

.card-fun:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

.preview-avatar {
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(160,103,58,0.2);
}

.preview-avatar:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 25px rgba(160,103,58,0.3);
}

.btn-fun {
    background: var(--gradient-primary);
    border: none;
    color: white;
    padding: 0.6rem 1.5rem;
    border-radius: var(--radius-md);
    font-weight: 500;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}

.btn-fun:hover {
    background: var(--gradient-secondary);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(160,103,58,0.3);
    color: white;
}

.btn-secondary {
    background: #6c757d;
    border: none;
    color: white;
    padding: 0.6rem 1.5rem;
    border-radius: var(--radius-md);
    font-weight: 500;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
    color: white;
}

.form-control:focus {
    border-color: var(--primary-caramel);
    box-shadow: 0 0 0 0.2rem rgba(160,103,58,0.25);
}

.input-group-text {
    border-color: #ced4da;
}

.google-badge {
    background: linear-gradient(45deg, #4285f4, #ea4335);
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 0.25rem;
    font-size: 0.75rem;
}
</style>
@endpush

@section('content')
<div class="profile-edit-container">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card-fun shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <h4 class="card-title mb-2" style="color: var(--primary-caramel); font-family: 'Itim', cursive;">
                                <i class="fas fa-user-edit me-2"></i>แก้ไขข้อมูลส่วนตัว
                            </h4>
                            <p class="text-muted">อัพเดทข้อมูลโปรไฟล์ของคุณ</p>
                        </div>

                    <form action="{{ route('profile.update') }}" 
                          method="POST" 
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- รูปโปรไฟล์ -->
                        <div class="text-center mb-4">
                            @if($user->avatar)
                                <img src="{{ $user->avatar }}" 
                                     alt="Profile Avatar" 
                                     class="rounded-circle mb-3 preview-avatar"
                                     style="width: 120px; height: 120px; object-fit: cover; border: 3px solid var(--primary-caramel);"
                                     onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=120&background=A0673A&color=ffffff&rounded=true'">
                            @else
                                <div class="rounded-circle mb-3 preview-avatar d-flex align-items-center justify-content-center"
                                     style="width: 120px; height: 120px; background: linear-gradient(135deg, #A0673A 0%, #D4955A 100%); border: 3px solid var(--primary-caramel);">
                                    <i class="fas fa-user fa-3x text-white"></i>
                                </div>
                            @endif
                            
                            <div class="d-flex justify-content-center">
                                <label class="btn-fun btn-sm">
                                    <i class="fas fa-upload me-2"></i>เปลี่ยนรูปโปรไฟล์
                                    <input type="file" 
                                           name="avatar" 
                                           class="d-none" 
                                           accept="image/jpeg,image/png,image/jpg,image/gif"
                                           onchange="previewImage(this)">
                                </label>
                            </div>
                            <small class="text-muted d-block mt-2">รองรับไฟล์ JPG, PNG, GIF (ไม่เกิน 2MB)</small>
                            @error('avatar')
                                <small class="text-danger d-block mt-1">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- ชื่อ -->
                        <div class="mb-3">
                            <label class="form-label">ชื่อ <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $user->name) }}"
                                   placeholder="กรอกชื่อของคุณ"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">ชื่อที่จะแสดงในระบบ</small>
                        </div>

                        <!-- อีเมล (แสดงอย่างเดียว ไม่สามารถแก้ไขได้) -->
                        <div class="mb-3">
                            <label class="form-label">อีเมล</label>
                            <div class="input-group">
                                <input type="email" 
                                       class="form-control bg-light" 
                                       value="{{ $user->email }}"
                                       readonly
                                       style="background-color: #f8f9fa !important;">
                                <span class="input-group-text bg-light border-start-0">
                                    <i class="fab fa-google text-danger me-1"></i>
                                    <small class="text-muted">Google</small>
                                </span>
                            </div>
                            <small class="form-text text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                อีเมลนี้เชื่อมโยงกับบัญชี Google ไม่สามารถแก้ไขได้
                            </small>
                        </div>

                        <!-- เบอร์โทรศัพท์ removed per request -->

                        <!-- (Address and password-change sections removed per design request) -->

                        <div class="d-flex justify-content-between pt-3">
                            <a href="{{ route('profile.show') }}" class="btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>ย้อนกลับ
                            </a>
                            <button type="submit" class="btn-fun">
                                <i class="fas fa-save me-2"></i>บันทึกการเปลี่ยนแปลง
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        
        // ตรวจสอบขนาดไฟล์ (2MB = 2 * 1024 * 1024 bytes)
        const maxSize = 2 * 1024 * 1024;
        if (file.size > maxSize) {
            alert('ไฟล์รูปภาพต้องมีขนาดไม่เกิน 2MB');
            input.value = '';
            return;
        }
        
        // ตรวจสอบประเภทไฟล์
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
            alert('กรุณาเลือกไฟล์รูปภาพ (JPG, PNG, GIF เท่านั้น)');
            input.value = '';
            return;
        }
        
        // แสดงตัวอย่างรูป
        const reader = new FileReader();
        reader.onload = function(e) {
            // สร้าง img element ใหม่แทนที่ div (ถ้ามี)
            const container = document.querySelector('.preview-avatar').parentElement;
            const newImg = document.createElement('img');
            newImg.src = e.target.result;
            newImg.alt = 'Profile Avatar';
            newImg.className = 'rounded-circle mb-3 preview-avatar';
            newImg.style.cssText = 'width: 120px; height: 120px; object-fit: cover; border: 3px solid var(--primary-caramel);';
            
            // แทนที่ element เก่า
            const oldElement = container.querySelector('.preview-avatar');
            container.replaceChild(newImg, oldElement);
        }
        reader.readAsDataURL(file);
    }
}

// เพิ่ม animation เมื่อโหลดหน้า
document.addEventListener('DOMContentLoaded', function() {
    const card = document.querySelector('.card-fun');
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    
    setTimeout(() => {
        card.style.transition = 'all 0.5s ease';
        card.style.opacity = '1';
        card.style.transform = 'translateY(0)';
    }, 100);
});
</script>
@endpush
@endsection
