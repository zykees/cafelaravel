@extends('admin.layouts.app')

@section('title', 'เพิ่มรายการอาหาร/สินค้า')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">เพิ่มรายการอาหาร/สินค้า</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.foods.store') }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">ชื่อรายการ *</label>
                    <input type="text" 
                           class="form-control @error('name') is-invalid @enderror" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}" 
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
                           value="{{ old('price') }}" 
                           step="0.01"
                           min="0"
                           required>
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">รูปภาพสินค้า *</label>
                    <div class="mb-2">
                        <input type="file" 
                               class="form-control @error('images') is-invalid @enderror" 
                               id="images" 
                               name="images[]" 
                               accept="image/*"
                               multiple
                               required>
                        @error('images')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">สามารถเลือกได้หลายรูป</div>
                    </input>
                    
                    <!-- Preview Images -->
                    <div id="imagePreviewContainer" class="row g-2 mt-2">
                    </div>
                    <input type="hidden" name="main_image" id="mainImage" value="0">
                    @error('main_image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">รายละเอียด *</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" 
                              name="description" 
                              rows="3" 
                              required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="ingredients" class="form-label">ส่วนผสม</label>
                    <textarea class="form-control @error('ingredients') is-invalid @enderror" 
                              id="ingredients" 
                              name="ingredients" 
                              rows="3">{{ old('ingredients') }}</textarea>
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
                               {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            เปิดใช้งาน
                        </label>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" 
                                class="form-check-input"
                                id="is_recommended"
                                name="is_recommended"
                                value="1"
                                {{ old('is_recommended') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_recommended">
                                แสดงในรายการแนะนำ
                            </label>
                        </div>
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

            // Update the hidden main_image input when radio changes
            const radio = col.querySelector('input[type="radio"]');
            radio.addEventListener('change', function() {
                document.getElementById('mainImage').value = this.value;
            });
        }
        reader.readAsDataURL(file);
    });

    // Set initial main image
    document.getElementById('mainImage').value = "0";
});
</script>
@endpush

