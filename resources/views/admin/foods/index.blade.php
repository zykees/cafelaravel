@extends('admin.layouts.app')

@section('title', 'จัดการอาหาร/สินค้า')

@section('content')

@push('styles')
<style>
    .bg-purple {
        background-color: #6f42c1;
    }
    .bg-pink {
        background-color: #e83e8c;
    }
</style>
@endpush
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>จัดการอาหาร/สินค้า</h2>
        <a href="{{ route('admin.foods.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>เพิ่มรายการใหม่
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>รูปภาพ</th>
                            <th>ชื่อรายการ</th>
                            <th>ราคา</th>
                            <th>สถานะ</th>
                            <th>แนะนำ</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($foods as $food)
                            <tr>
                                <td>
                                    @if($food->primaryImage)
                                        <img src="{{ Storage::url($food->primaryImage->image_path) }}" 
                                             alt="{{ $food->name }}" 
                                             class="img-thumbnail" 
                                             style="width: 100px; height: 100px; object-fit: cover;">
                                    @else
                                        <span class="text-muted">ไม่มีรูปภาพ</span>
                                    @endif
                                </td>
                                <td>{{ $food->name }}</td>
                                <td>{{ number_format($food->price, 2) }} บาท</td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input type="checkbox" 
                                               class="form-check-input toggle-status" 
                                               data-id="{{ $food->id }}"
                                               {{ $food->is_active ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input type="checkbox" 
                                               class="form-check-input toggle-recommended" 
                                               data-id="{{ $food->id }}"
                                               {{ $food->is_recommended ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.foods.edit', $food) }}" 
                                           class="btn btn-sm btn-warning"
                                           data-bs-toggle="tooltip"
                                           title="แก้ไข">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.foods.destroy', $food) }}" 
                                              method="POST" 
                                              class="d-inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-danger"
                                                    data-bs-toggle="tooltip"
                                                    title="ลบ"
                                                    data-item-name="{{ $food->name }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">ไม่พบข้อมูลรายการอาหาร/สินค้า</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $foods->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Toggle Status
    $('.toggle-status').change(function() {
        const $switch = $(this);
        const id = $switch.data('id');
        const isActive = $switch.prop('checked');
        $.ajax({
            url: `{{ url('admin/foods') }}/${id}/toggle-status`,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'สำเร็จ',
                        text: response.message,
                        timer: 1500
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'ผิดพลาด',
                        text: response.message || 'เกิดข้อผิดพลาดในการอัพเดทสถานะ'
                    });
                    // Reset switch state
                    $switch.prop('checked', !isActive);
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'ผิดพลาด',
                    text: 'เกิดข้อผิดพลาดในการอัพเดทสถานะ'
                });
                // Reset switch state
                $switch.prop('checked', !isActive);
            }
        });
    });

    // Toggle Recommended Status
    $('.toggle-recommended').change(function() {
        const $switch = $(this);
        const id = $switch.data('id');
        const isRecommended = $switch.prop('checked');
        $.ajax({
            url: `{{ url('admin/foods') }}/${id}/toggle-recommended`,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'สำเร็จ',
                        text: response.message,
                        timer: 1500
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'ผิดพลาด',
                        text: response.message || 'เกิดข้อผิดพลาดในการอัพเดทสถานะ'
                    });
                    // Reset switch state
                    $switch.prop('checked', !isRecommended);
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'ผิดพลาด',
                    text: 'เกิดข้อผิดพลาดในการอัพเดทสถานะ'
                });
                // Reset switch state
                $switch.prop('checked', !isRecommended);
            }
        });
    });

    // เปิดใช้งาน tooltips
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(tooltip => new bootstrap.Tooltip(tooltip));

    // จัดการการลบรายการ
    $('.delete-form').submit(function(e) {
        e.preventDefault();
        const form = this;
        const itemName = form.querySelector('button').getAttribute('data-item-name');
        
        Swal.fire({
            title: 'ยืนยันการลบ?',
            text: `คุณต้องการลบ "${itemName}" ใช่หรือไม่? การดำเนินการนี้ไม่สามารถย้อนกลับได้`,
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