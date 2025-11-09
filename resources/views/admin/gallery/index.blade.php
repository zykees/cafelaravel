@extends('admin.layouts.app')

@section('title', 'จัดการแกลเลอรี่')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>จัดการแกลเลอรี่</h2>
        <a href="{{ route('admin.gallery.upload') }}" class="btn btn-primary">
            <i class="fas fa-upload me-2"></i>อัพโหลดรูปภาพ
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            @if($galleries->isEmpty())
                <div class="text-center py-5">
                    <h4>ไม่พบรูปภาพ</h4>
                    <p>เริ่มต้นอัพโหลดรูปภาพได้เลย</p>
                </div>
            @else
                <div class="row g-4" id="sortable-gallery">
                    @foreach($galleries as $gallery)
                        <div class="col-md-4 mb-4" data-id="{{ $gallery->id }}">
                            <div class="card h-100">
                                <img src="{{ asset('storage/' . $gallery->cover_image) }}" 
                                     class="card-img-top" 
                                     alt="{{ $gallery->title }}"
                                     style="height: 200px; object-fit: cover;">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $gallery->title }}</h5>
                                    <p class="card-text text-muted">
                                        {{ Str::limit($gallery->description, 100) }}
                                    </p>
                                    @if($gallery->category)
                                        <div class="mb-2">
                                            <span class="badge bg-info">{{ $gallery->category }}</span>
                                        </div>
                                    @endif
                                    <div class="d-flex align-items-center">
                                        <small class="text-muted me-2">
                                            {{ count($gallery->image_list ?? []) + 1 }} รูปภาพ
                                        </small>
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-primary view-gallery"
                                                data-bs-toggle="modal"
                                                data-bs-target="#galleryModal-{{ $gallery->id }}">
                                            <i class="fas fa-images me-1"></i>ดูทั้งหมด
                                        </button>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent d-flex justify-content-between align-items-center">
                                    <div class="btn-group">
                                        <a href="{{ route('admin.gallery.edit', $gallery) }}" 
                                           class="btn btn-info btn-sm">
                                            <i class="fas fa-edit me-1"></i>แก้ไข
                                        </a>
                                        <form action="{{ route('admin.gallery.destroy', $gallery) }}" 
                                              method="POST" 
                                              class="delete-form d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash me-1"></i>ลบ
                                            </button>
                                        </form>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input toggle-status" 
                                               type="checkbox"
                                               {{ $gallery->is_active ? 'checked' : '' }}
                                               data-id="{{ $gallery->id }}">
                                    </div>
                                </div>
                            </div>

                            <!-- Modal -->
                            <div class="modal fade" id="galleryModal-{{ $gallery->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">{{ $gallery->title }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div id="carousel-{{ $gallery->id }}" class="carousel slide">
                                                <div class="carousel-inner">
                                                    <div class="carousel-item active">
                                                        <img src="{{ asset('storage/' . $gallery->cover_image) }}" 
                                                             class="d-block w-100" alt="{{ $gallery->title }}">
                                                    </div>
                                                    @foreach($gallery->image_list ?? [] as $image)
                                                        <div class="carousel-item">
                                                            <img src="{{ asset('storage/' . $image) }}" 
                                                                 class="d-block w-100" alt="{{ $gallery->title }}">
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <button class="carousel-control-prev" type="button" 
                                                        data-bs-target="#carousel-{{ $gallery->id }}" 
                                                        data-bs-slide="prev">
                                                    <span class="carousel-control-prev-icon"></span>
                                                </button>
                                                <button class="carousel-control-next" type="button" 
                                                        data-bs-target="#carousel-{{ $gallery->id }}" 
                                                        data-bs-slide="next">
                                                    <span class="carousel-control-next-icon"></span>
                                                </button>
                                            </div>
                                            <div class="mt-3">
                                                <p>{{ $gallery->description }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    {{ $galleries->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css" rel="stylesheet">
<style>
.card-img-top {
    transition: transform 0.3s ease;
}
.card:hover .card-img-top {
    transform: scale(1.05);
}
.modal-dialog {
    max-width: 800px;
}
.carousel-item img {
    height: 500px;
    object-fit: contain;
    background: #000;
}
.form-switch {
    padding-left: 2.5em;
}
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<script>
$(document).ready(function() {
    // Sortable Gallery
    $('#sortable-gallery').sortable({
        update: function(event, ui) {
            const items = [];
            $('#sortable-gallery > div').each(function(index) {
                items.push({
                    id: $(this).data('id'),
                    order: index
                });
            });

            $.ajax({
                url: '{{ route("admin.gallery.update-order") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    items: items
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'สำเร็จ',
                            text: 'อัพเดทลำดับเรียบร้อยแล้ว',
                            timer: 1500
                        });
                    }
                }
            });
        }
    });

    // Delete Confirmation
    $('.delete-form').submit(function(e) {
        e.preventDefault();
        const form = this;
        
        Swal.fire({
            title: 'ยืนยันการลบ?',
            text: "คุณไม่สามารถเรียกคืนข้อมูลได้!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'ใช่, ลบเลย!',
            cancelButtonText: 'ยกเลิก'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
@endpush