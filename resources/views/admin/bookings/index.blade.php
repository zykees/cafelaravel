@extends('admin.layouts.app')

@section('title', 'จัดการการจอง')

@push('styles')
<style>
.fc-event {
    cursor: pointer;
    padding: 6px;
    margin: 2px 0;
    border-radius: 4px;
    border: none;
}
.fc-event:hover {
    filter: brightness(90%);
}
.fc-daygrid-day.fc-day-today {
    background-color: rgba(var(--bs-primary-rgb), 0.1) !important;
}
.fc-toolbar-title {
    font-size: 1.5em !important;
    font-weight: bold !important;
}
#booking-calendar {
    min-height: 700px;
    margin: 20px 0;
    background: white;
    padding: 15px;
    border-radius: 8px;
}
.fc {
    max-width: 100%;
}
.fc-header-toolbar {
    margin-bottom: 1.5em !important;
}
.fc-day-grid-event {
    margin: 2px 5px !important;
    padding: 6px !important;
}
.fc-day-number {
    font-size: 1.2em;
}
.fc-today {
    background-color: #f8f9fa !important;
    font-weight: bold;
}
.booking-event {
    font-weight: 500;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.status-confirmed {
    background-color: #28a745 !important;
    border-left: 4px solid #1e7e34;
}
.status-pending {
    background-color: #ffc107 !important;
    border-left: 4px solid #d39e00;
}
.status-cancelled {
    background-color: #dc3545 !important;
    border-left: 4px solid #bd2130;
}
.fc .fc-button {
    padding: 8px 16px !important;
    font-weight: 500 !important;
    background: #0d6efd;
    border-color: #0d6efd;
}
.fc .fc-button:hover {
    background: #0b5ed7;
    border-color: #0a58ca;
}
.fc .fc-button-primary:not(:disabled).fc-button-active {
    background: #0b5ed7;
    border-color: #0a58ca;
}
.fc .fc-toolbar-title {
    font-size: 1.5rem !important;
}
.fc-day {
    transition: background-color 0.2s;
}
.fc-day:hover {
    background-color: #f8f9fa;
}
.fc-daygrid-day-number {
    font-weight: 500;
    color: #333;
}
.fc th {
    padding: 10px 0;
    background: #f8f9fa;
}
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Stats Cards -->
        <div class="col-md-3 mb-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>การจองทั้งหมด</h5>
                    <h2>{{ $stats['total'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>ยืนยันแล้ว</h5>
                    <h2>{{ $stats['confirmed'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5>รอดำเนินการ</h5>
                    <h2>{{ $stats['pending'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5>ยกเลิก</h5>
                    <h2>{{ $stats['cancelled'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar and List Toggle -->
    <div class="card mb-4">
        <div class="card-body">
            <ul class="nav nav-pills" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#list-view">
                        <i class="fas fa-list me-2"></i>รายการ
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#calendar-view">
                        <i class="fas fa-calendar-alt me-2"></i>ปฏิทิน
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="tab-content">
        <!-- List View -->
        <div class="tab-pane fade show active" id="list-view">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>รหัสการจอง</th>
                                    <th>โรงเรียน</th>
                                    <th>ระดับชั้น</th>
                                    <th>วันที่จอง</th>
                                    <th>จำนวนนักเรียน</th>
                                    <th>สถานะ</th>
                                    <th>จัดการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bookings as $booking)
                                    <tr>
                                        <td>#{{ $booking->id }}</td>
                                        <td>{{ $booking->school_name }}</td>
                                        <td>{{ $booking->grade_level ?? '-' }}</td>
                                        <td>{{ $booking->booking_date->format('d/m/Y') }}</td>
                                        <td>{{ $booking->student_count }}</td>
                                        <td>
                                            <span class="badge 
                                                @if($booking->status == 'pending') bg-warning text-dark
                                                @elseif($booking->status == 'confirmed') bg-success
                                                @elseif($booking->status == 'cancelled') bg-danger
                                                @endif">
                                                @if($booking->status == 'pending') รอดำเนินการ
                                                @elseif($booking->status == 'confirmed') ยืนยันแล้ว
                                                @elseif($booking->status == 'cancelled') ยกเลิก
                                                @endif
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.bookings.show', $booking) }}" 
                                               class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.bookings.quotation', $booking) }}" 
                                               class="btn btn-sm btn-primary">
                                                <i class="fas fa-file-invoice"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">ไม่พบข้อมูลการจอง</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $bookings->links() }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Calendar View -->
        <div class="tab-pane fade" id="calendar-view">
            <div class="card">
                <div class="card-body">
                    <div id="booking-calendar"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    var calendar;
    
    function renderCalendar() {
        if (calendar) {
            calendar.destroy();
        }

        var calendarEl = document.getElementById('booking-calendar');
        calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'th',
            firstDay: 0,
            height: 'auto',
            displayEventTime: false,
            handleWindowResize: true,
            headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek'
        },
        buttonText: {
            today: 'วันนี้',
            month: 'เดือน',
            week: 'สัปดาห์'
        },
        events: {!! json_encode($allBookings->map(function($booking) {
            $color = $booking['status'] === 'confirmed' ? '#28a745' : 
                     ($booking['status'] === 'pending' ? '#ffc107' : '#dc3545');
            return array_merge($booking, [
                'backgroundColor' => $color,
                'borderColor' => $color,
                'textColor' => $booking['status'] === 'pending' ? '#000' : '#fff',
                'classNames' => ['booking-event', 'status-' . $booking['status']]
            ]);
        })->toArray()) !!},
        eventClick: function(info) {
            if (info.event.url) {
                window.location.href = info.event.url;
                info.jsEvent.preventDefault();
            }
        },
        eventDidMount: function(info) {
            $(info.el).tooltip({
                title: info.event.title,
                placement: 'top',
                trigger: 'hover',
                container: 'body'
            });
        },
        datesSet: function(info) {
            calendar.render(); // Re-render when view changes
        },
        dayMaxEvents: true,
        views: {
            dayGrid: {
                dayMaxEventRows: 4
            }
        }
    });

    calendar.render();
    }

    // เมื่อคลิกที่แท็บปฏิทิน
    $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        if (e.target.href.includes('calendar-view')) {
            renderCalendar();
        }
    });

    // ถ้าเริ่มต้นที่แท็บปฏิทิน
    if (window.location.hash === '#calendar-view') {
        $('a[href="#calendar-view"]').tab('show');
    }
});
</script>
@endpush