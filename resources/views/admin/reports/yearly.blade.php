@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">รายงานรายปี - {{ $year }}</h3>
                    <div>
                        <form method="GET" class="d-inline-flex align-items-center">
                            <select class="form-control me-2" name="year">
                                @for($i = date('Y'); $i >= date('Y') - 5; $i--)
                                    <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                            <button type="submit" class="btn btn-primary">ค้นหา</button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <!-- สถิติภาพรวมของปี -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <h4>{{ $yearlyStats->sum('bookings') }}</h4>
                                    <p class="mb-0">จำนวนการจองทั้งปี</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h4>฿{{ number_format($yearlyStats->sum('revenue'), 2) }}</h4>
                                    <p class="mb-0">รายได้รวมทั้งปี</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h4>{{ number_format($yearlyStats->sum('participants')) }}</h4>
                                    <p class="mb-0">ผู้เข้าร่วมรวมทั้งปี</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <h4>฿{{ $yearlyStats->sum('bookings') > 0 ? number_format($yearlyStats->sum('revenue') / $yearlyStats->sum('bookings'), 2) : '0.00' }}</h4>
                                    <p class="mb-0">รายได้เฉลี่ย/การจอง</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- กราฟรายเดือน -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5>กราฟรายได้รายเดือน</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="yearlyChart" width="400" height="100"></canvas>
                        </div>
                    </div>

                    <!-- ตารางรายเดือน -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>เดือน</th>
                                    <th>จำนวนการจอง</th>
                                    <th>รายได้</th>
                                    <th>ผู้เข้าร่วม</th>
                                    <th>รายได้เฉลี่ย/การจอง</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $monthNames = ['มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน',
                                                   'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'];
                                    $yearlyData = $yearlyStats->keyBy('month');
                                @endphp

                                @for($i = 1; $i <= 12; $i++)
                                    @php
                                        $monthData = $yearlyData->get($i);
                                    @endphp
                                    <tr>
                                        <td>{{ $monthNames[$i-1] }}</td>
                                        <td>{{ $monthData ? number_format($monthData->bookings) : '0' }}</td>
                                        <td>฿{{ $monthData ? number_format($monthData->revenue, 2) : '0.00' }}</td>
                                        <td>{{ $monthData ? number_format($monthData->participants) : '0' }}</td>
                                        <td>฿{{ $monthData && $monthData->bookings > 0 ? number_format($monthData->revenue / $monthData->bookings, 2) : '0.00' }}</td>
                                    </tr>
                                @endfor
                            </tbody>
                            @if($yearlyStats->count() > 0)
                            <tfoot>
                                <tr class="table-active fw-bold">
                                    <td>รวม</td>
                                    <td>{{ number_format($yearlyStats->sum('bookings')) }}</td>
                                    <td>฿{{ number_format($yearlyStats->sum('revenue'), 2) }}</td>
                                    <td>{{ number_format($yearlyStats->sum('participants')) }}</td>
                                    <td>฿{{ number_format($yearlyStats->sum('revenue') / $yearlyStats->sum('bookings'), 2) }}</td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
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
// กราฒรายเดือน
const ctx = document.getElementById('yearlyChart').getContext('2d');
const yearlyData = @json($yearlyStats);

const monthNames = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 
                   'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];

// สร้างข้อมูลสำหรับ 12 เดือน
const labels = monthNames;
const revenues = [];
const bookingCounts = [];

// สร้าง lookup object
const dataLookup = {};
yearlyData.forEach(item => {
    dataLookup[item.month] = item;
});

// เติมข้อมูลสำหรับทุกเดือน
for(let i = 1; i <= 12; i++) {
    const monthData = dataLookup[i];
    revenues.push(monthData ? parseFloat(monthData.revenue) : 0);
    bookingCounts.push(monthData ? parseInt(monthData.bookings) : 0);
}

const yearlyChart = new Chart(ctx, {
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
</script>
@endpush
