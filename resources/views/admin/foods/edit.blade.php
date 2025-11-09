@extends('admin.layouts.app')

@section('title', 'แก้ไขรายการอาหาร/สินค้า')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">แก้ไขรายการอาหาร/สินค้า</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.foods.update', $food) }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">ชื่อรายการ *</label>
                    <input type="text" 
                           class="form-control @error('name') is-invalid @enderror" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', $food->name) }}" 
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">ราคา *</label>
                    <input type="number" 
                           class="form-control @error('price') is-invalid @enderror" 
                           id="price" 
                           name="price" 
                           value="{{ old('price', $food->price) }}" 
                           step="0.01"
                           min="0"
                           required>
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">รูปภาพสินค้า</label>
                    
                    <!-- แสดงรูปภาพปัจจุบัน -->
                    @if($food->images && $food->images->isNotEmpty())
                        <div class="row g-2 mb-3">
                            @foreach($food->images as $image)
                                <div class="col-md-3" id="existing-image-{{ $image->id }}">
                                    <div class="card h-100">
                                        <img src="{{ Storage::url($image->image_path) }}" 
                                             class="card-img-top" 
                                             alt="{{ $food->name }}"
                                             style="height: 150px; object-fit: cover;">
                                        <div class="card-body p-2">
                                            <div class="form-check">
                                                <input type="radio" 
                                                       class="form-check-input" 
                                                       name="primary_image_existing" 
                                                       value="{{ $image->id }}"
                                                       {{ $image->is_primary ? 'checked' : '' }}>
                                                <label class="form-check-label">ภาพหลัก</label>
                                            </div>
                                            <button type="button" 
                                                    class="btn btn-danger btn-sm mt-2"
                                                    onclick="removeExistingImage({{ $image->id }})">
                                                <i class="fas fa-trash"></i> ลบ
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    
                    <!-- เพิ่มรูปภาพใหม่ -->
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
                        <div class="form-text">เลือกรูปภาพเพิ่มเติม (ถ้าต้องการ)</div>
                    </div>
                    
                    <!-- Preview รูปภาพใหม่ -->
                    <div id="imagePreviewContainer" class="row g-2 mt-2">
                    </div>
                    
                    <!-- Hidden inputs for managing images -->
                    <input type="hidden" name="remove_images" id="removeImages" value="">
                    @error('images')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">รายละเอียด *</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" 
                              name="description" 
                              rows="3" 
                              required>{{ old('description', $food->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="ingredients" class="form-label">ส่วนผสม</label>
                    <textarea class="form-control @error('ingredients') is-invalid @enderror" 
                              id="ingredients" 
                              name="ingredients" 
                              rows="3">{{ old('ingredients', $food->ingredients) }}</textarea>
                    @error('ingredients')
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
                               {{ old('is_active', $food->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            เปิดใช้งาน
                        </label>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" 
                               class="form-check-input"
                               id="is_recommended"
                               name="is_recommended"
                               value="1"
                               {{ old('is_recommended', $food->is_recommended) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_recommended">
                            แสดงในรายการแนะนำ
                        </label>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.foods.index') }}" class="btn btn-secondary">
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
let removedImages = [];

document.addEventListener('DOMContentLoaded', function() {
    // Handle existing image primary selection
    const existingRadios = document.querySelectorAll('input[name="primary_image_existing"]');
    existingRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                // Uncheck new image radios
                const newRadios = document.querySelectorAll('input[name="primary_image_new"]');
                newRadios.forEach(r => r.checked = false);
            }
        });
    });
});

// Handle new image selection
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
                                   value="${index}">
                            <label class="form-check-label">ตั้งเป็นภาพหลัก</label>
                        </div>
                    </div>
                </div>
            `;
            
            container.appendChild(col);

            // Update existing image radios when new radio changes
            const radio = col.querySelector('input[type="radio"]');
            radio.addEventListener('change', function() {
                if (this.checked) {
                    // Uncheck existing image radios
                    const existingRadios = document.querySelectorAll('input[name="primary_image_existing"]');
                    existingRadios.forEach(r => r.checked = false);
                }
            });
        }
        reader.readAsDataURL(file);
    });
});

function removeExistingImage(imageId) {
    if (confirm('คุณแน่ใจหรือไม่ที่จะลบรูปภาพนี้?')) {
        // Add to removed list
        removedImages.push(imageId);
        document.getElementById('removeImages').value = removedImages.join(',');
        
        // Hide the image container
        const imageContainer = document.getElementById('existing-image-' + imageId);
        if (imageContainer) {
            imageContainer.style.display = 'none';
            
            // If this was the primary image, try to set another as primary
            const removedRadio = imageContainer.querySelector('input[name="primary_image_existing"]');
            if (removedRadio && removedRadio.checked) {
                removedRadio.checked = false;
                
                // Try to select another existing image as primary
                const otherRadios = document.querySelectorAll('input[name="primary_image_existing"]:not([value="' + imageId + '"])');
                const visibleRadios = Array.from(otherRadios).filter(radio => {
                    const container = radio.closest('[id^="existing-image-"]');
                    return container && container.style.display !== 'none';
                });
                
                if (visibleRadios.length > 0) {
                    visibleRadios[0].checked = true;
                }
            }
        }
    }
}
</script>
@endpush