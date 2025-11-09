@extends('admin.layouts.app')

@section('title', 'จัดการกิจกรรม')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>จัดการกิจกรรม</h2>
        <a href="{{ route('admin.activities.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>เพิ่มกิจกรรมใหม่
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>รูปภาพ</th>
                            <th>ชื่อกิจกรรม</th>
                            <th>จำนวนผู้เข้าร่วมสูงสุด/รอบ</th>
                            <th>ราคา/คน</th>
                            <th>สถานะ</th>
                            <th>แนะนำ</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($activities as $activity)
                            <tr>
                                <td>
                                    @if($activity->primaryImage)
                                        <img src="{{ Storage::url($activity->primaryImage->image_path) }}" 
                                             alt="{{ $activity->name }}" 
                                             class="img-thumbnail" 
                                             style="width: 100px; height: 100px; object-fit: cover;">
                                    @else
                                        <span class="text-muted">ไม่มีรูปภาพ</span>
                                    @endif
                                </td>
                                <td>{{ $activity->name }}</td>
                                <td>{{ $activity->max_participants }}</td>
                                <td>{{ number_format($activity->price, 2) }}</td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input type="checkbox" 
                                               class="form-check-input toggle-status" 
                                               data-id="{{ $activity->id }}"
                                               {{ $activity->is_active ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input type="checkbox" 
                                               class="form-check-input toggle-featured" 
                                               data-id="{{ $activity->id }}"
                                               {{ $activity->is_featured ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ route('admin.activities.edit', $activity) }}" 
                                       class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.activities.destroy', $activity) }}" 
                                          method="POST" 
                                          class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">ไม่พบข้อมูลกิจกรรม</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $activities->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Toggle Status
    $('.toggle-status').change(function() {
        const id = $(this).data('id');
        $.ajax({
            url: `/admin/activities/${id}/toggle-status`,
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
                }
            }
        });
    });

    // Toggle Featured Status
    $('.toggle-featured').change(function() {
        const id = $(this).data('id');
        $.ajax({
            url: `/admin/activities/${id}/toggle-featured`,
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
                }
            }
        });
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