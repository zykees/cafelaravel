@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">รายงานรายวัน - {{ $date->format('d/m/Y') }}</h3>
                    <div>
                        <form method="GET" class="d-inline-flex align-items-center">
                            <input type="date" class="form-control me-2" name="date" value="{{ $date->format('Y-m-d') }}">
                            <button type="submit" class="btn btn-primary">ค้นหา</button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <!-- สถิติภาพรวม -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <h4>{{ $dailyStats['total_bookings'] }}</h4>
                                    <p class="mb-0">จำนวนการจอง</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h4>฿{{ number_format($dailyStats['total_revenue'], 2) }}</h4>
                                    <p class="mb-0">รายได้รวม</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h4>{{ number_format($dailyStats['total_participants']) }}</h4>
                                    <p class="mb-0">ผู้เข้าร่วมรวม</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <h4>฿{{ $dailyStats['total_bookings'] > 0 ? number_format($dailyStats['total_revenue'] / $dailyStats['total_bookings'], 2) : '0.00' }}</h4>
                                    <p class="mb-0">รายได้เฉลี่ย/การจอง</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- รายการจองในวันนั้น -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>รหัสการจอง</th>
                                    <th>โรงเรียน</th>
                                    <th>ผู้ประสานงาน</th>
                                    <th>เวลาที่มาถึง</th>
                                    <th>จำนวนคน</th>
                                    <th>ราคารวม</th>
                                    <th>สถานะ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dailyStats['bookings'] as $booking)
                                <tr>
                                    <td>BK{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</td>
                                    <td>{{ $booking->school_name }}</td>
                                    <td>{{ $booking->coordinator_name }}</td>
                                    <td>{{ $booking->arrival_time ? \Carbon\Carbon::parse($booking->arrival_time)->format('H:i') : '-' }}</td>
                                    <td>{{ ($booking->student_count ?: 0) + ($booking->teacher_count ?: 0) + ($booking->parent_count ?: 0) }}</td>
                                    <td>฿{{ number_format($booking->total_amount, 2) }}</td>
                                    <td>
                                        @switch($booking->status)
                                            @case('pending')
                                                <span class="badge bg-warning">รอดำเนินการ</span>
                                                @break
                                            @case('confirmed')
                                                <span class="badge bg-success">ยืนยันแล้ว</span>
                                                @break
                                            @case('completed')
                                                <span class="badge bg-primary">เสร็จสิ้น</span>
                                                @break
                                            @case('cancelled')
                                                <span class="badge bg-danger">ยกเลิก</span>
                                                @break
                                        @endswitch
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">ไม่มีการจองในวันนี้</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
