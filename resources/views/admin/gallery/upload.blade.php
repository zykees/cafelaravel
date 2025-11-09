@extends('admin.layouts.app')

@section('title', 'อัพโหลดรูปภาพ')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">อัพโหลดรูปภาพ</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.gallery.store') }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="title" class="form-label">ชื่อโพสต์ *</label>
                    <input type="text" 
                           class="form-control @error('title') is-invalid @enderror" 
                           id="title" 
                           name="title" 
                           value="{{ old('title') }}" 
                           required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">รายละเอียด</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" 
                              name="description" 
                              rows="3">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="cover_image" class="form-label">รูปภาพหลัก *</label>
                    <input type="file" 
                           class="form-control @error('cover_image') is-invalid @enderror" 
                           id="cover_image" 
                           name="cover_image" 
                           accept="image/*" 
                           required>
                    @error('cover_image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div id="cover-preview" class="mt-2"></div>
                </div>

                <div class="mb-3">
                    <label for="image_list" class="form-label">รูปภาพเพิ่มเติม</label>
                    <input type="file" 
                           class="form-control @error('image_list') is-invalid @enderror" 
                           id="image_list" 
                           name="image_list[]" 
                           accept="image/*" 
                           multiple>
                    @error('image_list')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @error('image_list.*')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">
                        สามารถเลือกได้หลายรูปภาพ (JPG, PNG ไม่เกิน 2MB ต่อรูป)
                    </small>
                    <div id="gallery-preview" class="mt-2 row g-2"></div>
                    <div id="selected-files" class="mt-2"></div>
                </div>

                <div class="mb-3">
                    <label for="sort_order" class="form-label">ลำดับ</label>
                    <input type="number" 
                           class="form-control @error('sort_order') is-invalid @enderror" 
                           id="sort_order" 
                           name="sort_order" 
                           value="{{ old('sort_order', 0) }}">
                    @error('sort_order')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" 
                               class="form-check-input" 
                               id="is_active" 
                               name="is_active" 
                               value="1" 
                               {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            เปิดใช้งาน
                        </label>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.gallery.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>กลับ
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload me-2"></i>อัพโหลด
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('cover_image').addEventListener('change', function(e) {
    const preview = document.getElementById('cover-preview');
    preview.innerHTML = '';
    
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `
                <img src="${e.target.result}" class="img-thumbnail" style="max-height: 200px;">
            `;
        }
        reader.readAsDataURL(this.files[0]);
    }
});

document.getElementById('image_list').addEventListener('change', function(e) {
    const preview = document.getElementById('gallery-preview');
    const selectedFiles = document.getElementById('selected-files');
    preview.innerHTML = '';
    
    if (this.files) {
        // แสดงจำนวนไฟล์ที่เลือก
        selectedFiles.innerHTML = `<div class="alert alert-info">
            เลือก ${this.files.length} ไฟล์: ${Array.from(this.files).map(f => f.name).join(', ')}
        </div>`;
        
        Array.from(this.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML += `
                    <div class="col-4">
                        <img src="${e.target.result}" class="img-thumbnail" style="height: 100px; object-fit: cover;">
                    </div>
                `;
            }
            reader.readAsDataURL(file);
        });
    } else {
        selectedFiles.innerHTML = '';
    }
});
</script>
@endpush