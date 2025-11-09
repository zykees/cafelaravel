@extends('admin.layouts.app')

@section('title', 'รายละเอียดผู้ใช้')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- ข้อมูลผู้ใช้ -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user me-2"></i>ข้อมูลผู้ใช้
                    </h5>
                </div>
                <div class="card-body text-center">
                    @if($user->avatar)
                        <img src="{{ $user->avatar }}" alt="{{ $user->name }}" 
                             class="rounded-circle mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                    @else
                        <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 100px; height: 100px;">
                            <i class="fas fa-user fa-2x text-white"></i>
                        </div>
                    @endif
                    
                    <h5>{{ $user->name }}</h5>
                    <p class="text-muted">{{ $user->email }}</p>
                    
                    <div class="mb-3">
                        @if($user->role === 'admin')
                            <span class="badge bg-danger">ผู้ดูแลระบบ</span>
                        @else
                            <span class="badge bg-primary">ผู้ใช้งาน</span>
                        @endif
                        
                        @if($user->is_active ?? true)
                            <span class="badge bg-success">เปิดใช้งาน</span>
                        @else
                            <span class="badge bg-secondary">ปิดใช้งาน</span>
                        @endif
                    </div>
                    
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>วันที่สมัคร:</strong></td>
                            <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>แก้ไขล่าสุด:</strong></td>
                            <td>{{ $user->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>จำนวนการจอง:</strong></td>
                            <td><span class="badge bg-success">{{ $bookings->total() }}</span></td>
                        </tr>
                    </table>
                    
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>แก้ไข
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>กลับ
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- ประวัติการจอง -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-calendar-alt me-2"></i>ประวัติการจอง
                    </h5>
                </div>
                <div class="card-body">
                    @if($bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>วันที่จอง</th>
                                        <th>โรงเรียน</th>
                                        <th>วันที่เยี่ยมชม</th>
                                        <th>จำนวนคน</th>
                                        <th>สถานะ</th>
                                        <th>จัดการ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bookings as $booking)
                                    <tr>
                                        <td>{{ $booking->created_at->format('d/m/Y') }}</td>
                                        <td>{{ $booking->school_name }}</td>
                                        <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d/m/Y') }}</td>
                                        <td>
                                            <small class="text-muted">
                                                นร: {{ $booking->student_count ?? 0 }} | 
                                                ครู: {{ $booking->teacher_count ?? 0 }} | 
                                                ผู้ปกครอง: {{ $booking->parent_count ?? 0 }}
                                            </small>
                                        </td>
                                        <td>
                                            @switch($booking->status)
                                                @case('pending')
                                                    <span class="badge bg-warning">รอยืนยัน</span>
                                                    @break
                                                @case('confirmed')
                                                    <span class="badge bg-success">ยืนยันแล้ว</span>
                                                    @break
                                                @case('cancelled')
                                                    <span class="badge bg-danger">ยกเลิก</span>
                                                    @break
                                                @case('completed')
                                                    <span class="badge bg-info">เสร็จสิ้น</span>
                                                    @break
                                            @endswitch
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.bookings.show', $booking) }}" 
                                               class="btn btn-outline-info btn-sm" title="ดูรายละเอียด">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        {{ $bookings->links() }}
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <p class="text-muted">ไม่มีประวัติการจอง</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection