@extends('admin.layouts.app')

@section('title', 'แก้ไขแกลเลอรี่')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">แก้ไขแกลเลอรี่</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.gallery.update', $gallery) }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="title" class="form-label">ชื่อโพสต์ *</label>
                    <input type="text" 
                           class="form-control @error('title') is-invalid @enderror" 
                           id="title" 
                           name="title" 
                           value="{{ old('title', $gallery->title) }}" 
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
                              rows="3">{{ old('description', $gallery->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">รูปภาพหลักปัจจุบัน</label>
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $gallery->cover_image) }}" 
                             alt="{{ $gallery->title }}"
                             class="img-thumbnail"
                             style="max-height: 200px;">
                    </div>
                    <label for="cover_image" class="form-label">เปลี่ยนรูปภาพหลัก</label>
                    <input type="file" 
                           class="form-control @error('cover_image') is-invalid @enderror" 
                           id="cover_image" 
                           name="cover_image" 
                           accept="image/*">
                    @error('cover_image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div id="cover-preview" class="mt-2"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">รูปภาพเพิ่มเติมปัจจุบัน</label>
                    <div class="row g-2 mb-2">
                        @foreach($gallery->image_list ?? [] as $index => $image)
                            <div class="col-md-3" id="image-{{ $index }}">
                                <div class="card">
                                    <img src="{{ asset('storage/' . $image) }}" 
                                         class="card-img-top"
                                         alt="Image {{ $index + 1 }}"
                                         style="height: 150px; object-fit: cover;">
                                    <div class="card-body p-2">
                                        <button type="button" 
                                                class="btn btn-danger btn-sm w-100 delete-image"
                                                data-gallery-id="{{ $gallery->id }}"
                                                data-image-index="{{ $index }}">
                                            <i class="fas fa-trash"></i> ลบ
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <label for="image_list" class="form-label">เพิ่มรูปภาพใหม่</label>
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
                           value="{{ old('sort_order', $gallery->sort_order) }}">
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
                               {{ old('is_active', $gallery->is_active) ? 'checked' : '' }}>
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

// ลบรูปภาพ
document.querySelectorAll('.delete-image').forEach(button => {
    button.addEventListener('click', function() {
        if (confirm('คุณแน่ใจที่จะลบรูปภาพนี้?')) {
            const galleryId = this.dataset.galleryId;
            const imageIndex = this.dataset.imageIndex;

            fetch(`/admin/gallery/${galleryId}/images/${imageIndex}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById(`image-${imageIndex}`).remove();
                } else {
                    alert('เกิดข้อผิดพลาดในการลบรูปภาพ');
                }
            });
        }
    });
});
</script>
@endpush
