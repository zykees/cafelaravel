@extends('admin.layouts.app')

@section('title', 'จัดการข่าวประชาสัมพันธ์')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>จัดการข่าวประชาสัมพันธ์</h2>
        <a href="{{ route('admin.news.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>เพิ่มข่าวใหม่
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>รูปภาพ</th>
                            <th>หัวข้อ</th>
                            <th>วันที่เผยแพร่</th>
                            <th>ลำดับความสำคัญ</th>
                            <th>สถานะ</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($news as $item)
                            <tr>
                                <td>
                                    @if($item->primaryImage)
                                        <img src="{{ Storage::url($item->primaryImage->image_path) }}" 
                                             alt="{{ $item->title }}" 
                                             class="img-thumbnail" 
                                             style="width: 100px; height: 100px; object-fit: cover;">
                                    @else
                                        <span class="text-muted">ไม่มีรูปภาพ</span>
                                    @endif
                                </td>
                                <td>{{ $item->title }}</td>
                                <td>{{ $item->publish_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $item->priority }}</td>
                                <td>
                                    @if($item->is_active)
                                        <span class="badge bg-success">เปิดใช้งาน</span>
                                    @else
                                        <span class="badge bg-danger">ปิดใช้งาน</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.news.edit', $item) }}" 
                                       class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.news.destroy', $item) }}" 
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
                                <td colspan="6" class="text-center">ไม่พบข้อมูลข่าวประชาสัมพันธ์</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $news->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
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