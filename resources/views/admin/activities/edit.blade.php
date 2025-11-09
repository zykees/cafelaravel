@extends('admin.layouts.app')

@section('title', 'แก้ไขกิจกรรม')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">แก้ไขกิจกรรม</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.activities.update', $activity) }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">ชื่อกิจกรรม *</label>
                    <input type="text" 
                           class="form-control @error('name') is-invalid @enderror" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', $activity->name) }}" 
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">รายละเอียด *</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" 
                              name="description" 
                              rows="5" 
                              required>{{ old('description', $activity->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="duration" class="form-label">ระยะเวลากิจกรรม</label>
                    <input type="text" 
                           class="form-control @error('duration') is-invalid @enderror" 
                           id="duration" 
                           name="duration" 
                           value="{{ old('duration', $activity->duration) }}"
                           placeholder="เช่น 2 ชั่วโมง, 45 นาที">
                    @error('duration')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">ระบุระยะเวลาในการทำกิจกรรม เช่น 2 ชั่วโมง, 45 นาที</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">รูปภาพกิจกรรม</label>
                    
                    <!-- Existing Images -->
                    <div class="row g-2 mb-3">
                        @foreach($activity->images as $image)
                            <div class="col-md-3 position-relative" id="image-{{ $image->id }}">
                                <div class="card h-100">
                                    <img src="{{ Storage::url($image->image_path) }}" 
                                         class="card-img-top" 
                                         alt="Activity image"
                                         style="height: 150px; object-fit: cover;">
                                    <div class="card-body p-2">
                                        <div class="form-check">
                                            <input type="radio" 
                                                   class="form-check-input" 
                                                   name="primary_image" 
                                                   value="{{ $image->id }}"
                                                   {{ $image->is_primary ? 'checked' : '' }}>
                                            <label class="form-check-label">ภาพหลัก</label>
                                        </div>
                                        <button type="button" 
                                                class="btn btn-danger btn-sm mt-2 delete-image"
                                                data-image-id="{{ $image->id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Upload New Images -->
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
                    
                    <!-- Preview New Images -->
                    <div id="imagePreviewContainer" class="row g-2 mt-2">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="max_participants" class="form-label">จำนวนผู้เข้าร่วมสูงสุดต่อรอบ *</label>
                        <input type="number" 
                               class="form-control @error('max_participants') is-invalid @enderror" 
                               id="max_participants" 
                               name="max_participants" 
                               value="{{ old('max_participants', $activity->max_participants) }}" 
                               required>
                        <div class="form-text">จำนวนผู้เข้าร่วมสูงสุดที่รับได้ต่อ 1 รอบ</div>
                        @error('max_participants')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="price" class="form-label">ราคาต่อคน *</label>
                        <input type="number" 
                               class="form-control @error('price') is-invalid @enderror" 
                               id="price" 
                               name="price" 
                               value="{{ old('price', $activity->price) }}" 
                               step="0.01" 
                               required>
                        <div class="form-text">ราคาต่อผู้เข้าร่วม 1 คน</div>
                        @error('price')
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
                               {{ $activity->is_active ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            เปิดใช้งาน
                        </label>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" 
                               class="form-check-input" 
                               id="is_featured" 
                               name="is_featured" 
                               value="1"
                               {{ $activity->is_featured ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_featured">
                            แสดงในกิจกรรมแนะนำ
                        </label>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.activities.index') }}" class="btn btn-secondary">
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
// Preview new images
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
        }
        reader.readAsDataURL(file);
    });
});

// Delete existing images
document.querySelectorAll('.delete-image').forEach(button => {
    button.addEventListener('click', function() {
        if (confirm('คุณแน่ใจที่จะลบรูปภาพนี้?')) {
            const imageId = this.dataset.imageId;
            fetch(`/admin/activities/{{ $activity->id }}/images/${imageId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById(`image-${imageId}`).remove();
                } else {
                    alert('เกิดข้อผิดพลาดในการลบรูปภาพ');
                }
            });
        }
    });
});
</script>
@endpush