@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- สถิติภาพรวม -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="text-xs font-weight-bold text-uppercase mb-1">การจองวันนี้ (รวมทั้งหมด)</div>
                            <div class="h5 mb-0 font-weight-bold">{{ number_format($stats['today_bookings']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="text-xs font-weight-bold text-uppercase mb-1">รายได้วันนี้ (ยืนยันแล้ว)</div>
                            <div class="h5 mb-0 font-weight-bold">฿{{ number_format($stats['today_revenue'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card bg-info text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="text-xs font-weight-bold text-uppercase mb-1">การจองเดือนนี้ (รวมทั้งหมด)</div>
                            <div class="h5 mb-0 font-weight-bold">{{ number_format($stats['month_bookings']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="card bg-warning text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="text-xs font-weight-bold text-uppercase mb-1">รายได้เดือนนี้ (ยืนยันแล้ว)</div>
                            <div class="h5 mb-0 font-weight-bold">฿{{ number_format($stats['month_revenue'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- ฟอร์มสร้างรายงาน -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-export me-2"></i>สร้างรายงาน Excel
                    </h3>
                </div>
                <div class="card-body">
                    <form id="reportForm" method="POST" action="{{ route('admin.reports.export') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="start_date" class="form-label">วันที่เริ่มต้น</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date" 
                                           value="{{ request('start_date', date('Y-m-01')) }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="end_date" class="form-label">วันที่สิ้นสุด</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date" 
                                           value="{{ request('end_date', date('Y-m-d')) }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="report_type" class="form-label">ประเภทรายงาน</label>
                                    <select class="form-control" id="report_type" name="report_type" required>
                                        <option value="">เลือกประเภทรายงาน</option>
                                        <option value="booking">รายงานการจอง (ยืนยันแล้ว)</option>
                                        <option value="revenue">รายงานรายได้รายวัน (ยืนยันแล้ว)</option>
                                        <option value="activity">รายงานกิจกรรม (ยืนยันแล้ว)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-download me-2"></i>ดาวน์โหลด Excel
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- กราฟรายได้รายเดือน -->
            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-area me-2"></i>รายได้ 6 เดือนล่าสุด
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" width="400" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- สถิติด้านข้าง -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-hourglass-half me-2"></i>สถานะการจอง
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span>รอดำเนินการ</span>
                        <span class="badge bg-warning">{{ number_format($stats['pending_bookings']) }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span>ยืนยันแล้ว</span>
                        <span class="badge bg-success">{{ number_format($stats['confirmed_bookings']) }}</span>
                    </div>
                </div>
            </div>

            <!-- กิจกรรมยอดนิยม -->
            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-star me-2"></i>กิจกรรมยอดนิยม
                    </h3>
                </div>
                <div class="card-body">
                    @foreach($popularActivities as $activity)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <div class="fw-bold">{{ $activity->name }}</div>
                            <small class="text-muted">฿{{ number_format($activity->price) }}/คน</small>
                        </div>
                        <span class="badge bg-primary">{{ $activity->booking_count }} ครั้ง</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- รายงานอื่นๆ -->
            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-alt me-2"></i>รายงานอื่นๆ
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.reports.daily') }}" class="btn btn-outline-primary">
                            <i class="fas fa-calendar-day me-2"></i>รายงานวันนี้ (ยืนยันแล้ว)
                        </a>
                        <a href="{{ route('admin.reports.monthly') }}" class="btn btn-outline-info">
                            <i class="fas fa-calendar-alt me-2"></i>รายงานรายเดือน
                        </a>
                        <a href="{{ route('admin.reports.yearly') }}" class="btn btn-outline-success">
                            <i class="fas fa-calendar me-2"></i>รายงานรายปี
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// กราฟรายได้รายเดือน
const ctx = document.getElementById('revenueChart').getContext('2d');
const monthlyData = @json($monthlyData);

const labels = monthlyData.map(item => {
    const monthNames = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 
                       'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
    return monthNames[item.month - 1] + ' ' + item.year;
});

const revenues = monthlyData.map(item => parseFloat(item.revenue) || 0);
const bookingCounts = monthlyData.map(item => parseInt(item.count) || 0);

const revenueChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'รายได้ (บาท)',
            data: revenues,
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.1,
            yAxisID: 'y'
        }, {
            label: 'จำนวนการจอง',
            data: bookingCounts,
            borderColor: 'rgb(255, 99, 132)',
            backgroundColor: 'rgba(255, 99, 132, 0.2)',
            tension: 0.1,
            yAxisID: 'y1'
        }]
    },
    options: {
        responsive: true,
        interaction: {
            mode: 'index',
            intersect: false,
        },
        scales: {
            x: {
                display: true,
                title: {
                    display: true,
                    text: 'เดือน'
                }
            },
            y: {
                type: 'linear',
                display: true,
                position: 'left',
                title: {
                    display: true,
                    text: 'รายได้ (บาท)'
                }
            },
            y1: {
                type: 'linear',
                display: true,
                position: 'right',
                title: {
                    display: true,
                    text: 'จำนวนการจอง'
                },
                grid: {
                    drawOnChartArea: false,
                },
            }
        }
    }
});

// Validation ฟอร์ม
document.getElementById('reportForm').addEventListener('submit', function(e) {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    const reportType = document.getElementById('report_type').value;

    if (!reportType) {
        e.preventDefault();
        alert('กรุณาเลือกประเภทรายงาน');
        return;
    }

    if (startDate && endDate && new Date(startDate) > new Date(endDate)) {
        e.preventDefault();
        alert('วันที่เริ่มต้นต้องไม่เกินวันที่สิ้นสุด');
        return;
    }
});
</script>
@endpush
