@extends('admin.layouts.app')

@section('title', 'เพิ่มข่าวประชาสัมพันธ์')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">เพิ่มข่าวประชาสัมพันธ์</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.news.store') }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="title" class="form-label">หัวข้อข่าว *</label>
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
                    <label for="content" class="form-label">เนื้อหา *</label>
                    <textarea class="form-control @error('content') is-invalid @enderror" 
                              id="content" 
                              name="content" 
                              rows="5" 
                              required>{{ old('content') }}</textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">รูปภาพ</label>
                    <div class="mb-2">
                        <input type="file" 
                               class="form-control @error('images') is-invalid @enderror" 
                               id="images" 
                               name="images[]" 
                               accept="image/*"
                               multiple>
                        @error('images')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">สามารถเลือกได้หลายรูป</div>
                    </div>
                    
                    <!-- Preview Images -->
                    <div id="imagePreviewContainer" class="row g-2 mt-2">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="publish_at" class="form-label">วันที่เผยแพร่ *</label>
                        <input type="datetime-local" 
                               class="form-control @error('publish_at') is-invalid @enderror" 
                               id="publish_at" 
                               name="publish_at" 
                               value="{{ old('publish_at', now()->format('Y-m-d\TH:i')) }}" 
                               required>
                        @error('publish_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="priority" class="form-label">ลำดับความสำคัญ *</label>
                        <input type="number" 
                               class="form-control @error('priority') is-invalid @enderror" 
                               id="priority" 
                               name="priority" 
                               value="{{ old('priority', 0) }}" 
                               required>
                        @error('priority')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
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
                    <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>กลับ
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>บันทึก
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('images').addEventListener('change', function(event) {
    const container = document.getElementById('imagePreviewContainer');
    container.innerHTML = ''; // Clear existing previews

    Array.from(event.target.files).forEach((file, index) => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const col = document.createElement('div');
            col.className = 'col-md-3';
            
            col.innerHTML = `
                <div class="card h-100">
                    <img src="${e.target.result}" 
                         class="card-img-top" 
                         alt="Preview"
                         style="height: 150px; object-fit: cover;">
                    <div class="card-body p-2">
                        <div class="form-check">
                            <input type="radio" 
                                   class="form-check-input" 
                                   name="primary_image_new" 
                                   value="${index}"
                                   ${index === 0 ? 'checked' : ''}>
                            <label class="form-check-label">ตั้งเป็นภาพหลัก</label>
                        </div>
                    </div>
                </div>
            `;
            
            container.appendChild(col);
        }
        reader.readAsDataURL(file);
    });
});
</script>
@endpush