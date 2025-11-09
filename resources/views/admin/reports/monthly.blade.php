@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">รายงานรายเดือน - {{ $month->format('F Y') }}</h3>
                    <div>
                        <form method="GET" class="d-inline-flex align-items-center">
                            <input type="month" class="form-control me-2" name="month" value="{{ $month->format('Y-m') }}">
                            <button type="submit" class="btn btn-primary">ค้นหา</button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <!-- สถิติภาพรวมของเดือน -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <h4>{{ $monthlyStats->sum('bookings') }}</h4>
                                    <p class="mb-0">จำนวนการจองทั้งเดือน</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h4>฿{{ number_format($monthlyStats->sum('revenue'), 2) }}</h4>
                                    <p class="mb-0">รายได้รวมทั้งเดือน</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h4>{{ number_format($monthlyStats->sum('participants')) }}</h4>
                                    <p class="mb-0">ผู้เข้าร่วมรวมทั้งเดือน</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <h4>฿{{ $monthlyStats->count() > 0 ? number_format($monthlyStats->sum('revenue') / $monthlyStats->sum('bookings'), 2) : '0.00' }}</h4>
                                    <p class="mb-0">รายได้เฉลี่ย/การจอง</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ตารางรายวัน -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>วันที่</th>
                                    <th>จำนวนการจอง</th>
                                    <th>รายได้</th>
                                    <th>ผู้เข้าร่วม</th>
                                    <th>รายได้เฉลี่ย/การจอง</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($monthlyStats as $stat)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($stat->date)->format('d/m/Y') }}</td>
                                    <td>{{ number_format($stat->bookings) }}</td>
                                    <td>฿{{ number_format($stat->revenue, 2) }}</td>
                                    <td>{{ number_format($stat->participants) }}</td>
                                    <td>฿{{ $stat->bookings > 0 ? number_format($stat->revenue / $stat->bookings, 2) : '0.00' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">ไม่มีข้อมูลในเดือนนี้</td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if($monthlyStats->count() > 0)
                            <tfoot>
                                <tr class="table-active fw-bold">
                                    <td>รวม</td>
                                    <td>{{ number_format($monthlyStats->sum('bookings')) }}</td>
                                    <td>฿{{ number_format($monthlyStats->sum('revenue'), 2) }}</td>
                                    <td>{{ number_format($monthlyStats->sum('participants')) }}</td>
                                    <td>฿{{ number_format($monthlyStats->sum('revenue') / $monthlyStats->sum('bookings'), 2) }}</td>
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
