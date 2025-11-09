@extends('frontend.layouts.app')

@section('title', 'ประวัติการจอง')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- สถิติการจอง -->
        <div class="col-12 mb-4">
            <div class="row g-3">
                <div class="col-md">
                    <div class="card-fun shadow-sm h-100">
                        <div class="card-fun-header d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-subtitle mb-2">การจองทั้งหมด</h6>
                                <h2 class="card-title mb-0">{{ number_format($statistics['total_bookings']) }}</h2>
                            </div>
                            <i class="fas fa-calendar fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md">
                    <div class="card-fun shadow-sm h-100">
                        <div class="card-fun-header d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-subtitle mb-2">ยอดรวมทั้งหมด</h6>
                                <h2 class="card-title mb-0">฿{{ number_format($statistics['total_spent']) }}</h2>
                            </div>
                            <i class="fas fa-coins fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md">
                    <div class="card-fun shadow-sm h-100">
                        <div class="card-fun-header d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-subtitle mb-2">รอการยืนยัน</h6>
                                <h2 class="card-title mb-0">{{ number_format($statistics['pending_bookings']) }}</h2>
                            </div>
                            <i class="fas fa-clock fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ตารางประวัติการจอง -->
        <div class="col-12">
            <div class="card-fun shadow-sm">
                <div class="card-fun-header">
                    <h4 class="card-title mb-0">ประวัติการจองทั้งหมด</h4>
                </div>
                <div class="card-body">

                    @if($bookings->isEmpty())
                        <div class="text-center py-5">
                            <img src="https://i.ibb.co/xGkwpx7/no-bookings.png" 
                                 alt="No bookings" 
                                 style="max-width: 200px;">
                            <h4 class="mt-4">ยังไม่มีประวัติการจอง</h4>
                            <p class="text-muted">ดูรายการกิจกรรมและจองได้เลย</p>
                            <a href="{{ route('activities.index') }}" class="btn-fun">
                                <i class="fas fa-search me-2"></i>ดูกิจกรรมทั้งหมด
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>รหัสการจอง</th>
                                        <th>โรงเรียน</th>
                                        <th>วันที่จอง</th>
                                        <th>กิจกรรม</th>
                                        <th>จำนวนผู้เข้าร่วม</th>
                                        <th>ราคารวม</th>
                                        <th>สถานะ</th>
                                        <th>จัดการ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bookings as $booking)
                                        <tr>
                                            <td>#{{ $booking->id }}</td>
                                            <td>
                                                {{ $booking->school_name }}<br>
                                                <small class="text-muted">{{ $booking->coordinator_name }}</small>
                                            </td>
                                            <td>
                                                {{ $booking->booking_date->format('d/m/Y') }}<br>
                                                <small class="text-muted">
                                                    @if($booking->arrival_time)
                                                        เวลา: {{ $booking->arrival_time }}
                                                        @if(!str_contains($booking->arrival_time, 'น.'))
                                                            น.
                                                        @endif
                                                    @else
                                                        ไม่ระบุเวลา
                                                    @endif
                                                </small>
                                            </td>
                                            <td>
                                                @foreach($booking->activities as $activity)
                                                    <div class="mb-1">{{ $activity->name }}</div>
                                                @endforeach
                                            </td>
                                            <td>
                                                <div>นักเรียน: {{ $booking->student_count }} คน</div>
                                                <div>ครู: {{ $booking->teacher_count }} คน</div>
                                                <div>ผู้ปกครอง: {{ $booking->parent_count }} คน</div>
                                            </td>
                                            <td>฿{{ number_format($booking->total_price) }}</td>
                                            <td>
                                                <span class="badge 
                                                    @if($booking->status == 'pending') bg-warning
                                                    @elseif($booking->status == 'confirmed') bg-success
                                                    @elseif($booking->status == 'cancelled') bg-danger
                                                    @endif">
                                                    {{ __("bookings.status.{$booking->status}") }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('bookings.show', $booking) }}" 
                                                       class="btn-fun btn-sm" 
                                                       title="ดูรายละเอียดและแก้ไข"
                                                       data-bs-toggle="tooltip">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    
                                                    @if(in_array($booking->status, ['pending', 'confirmed']))
                                                        <form action="{{ route('bookings.cancel', $booking) }}" 
                                                              method="POST" 
                                                              style="display: inline-block;"
                                                              onsubmit="return confirm('คุณแน่ใจหรือไม่ที่จะยกเลิกการจองนี้?')">
                                                            @csrf
                                                            <button type="submit" 
                                                                    class="btn btn-danger btn-sm"
                                                                    title="ยกเลิกการจอง"
                                                                    data-bs-toggle="tooltip">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-4">
                            {{ $bookings->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmCancel(url) {
    if (confirm('คุณต้องการยกเลิกการจองนี้ใช่หรือไม่?')) {
        // สร้าง form สำหรับส่ง POST request
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = url;
        
        // เพิ่ม CSRF token
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        // แนบ form เข้ากับ document และ submit
        document.body.appendChild(form);
        form.submit();
    }
}

// เปิดใช้งาน tooltips เมื่อหน้าโหลดเสร็จ
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});
</script>
@endpush
