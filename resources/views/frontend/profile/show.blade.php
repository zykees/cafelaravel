@extends('frontend.layouts.app')

@section('title', 'โปรไฟล์ของฉัน')

@section('content')
<div class="container py-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- ข้อมูลส่วนตัว -->
        <div class="col-lg-4 mb-4">
            <div class="card-fun shadow-sm">
                <div class="card-body text-center p-4">
                    <img src="{{ $user->avatar ?? asset('images/default-avatar.png') }}" 
                         alt="{{ $user->name }}" 
                         class="rounded-circle mb-3"
                         style="width: 120px; height: 120px; object-fit: cover;">
                    
                    <h4 class="mb-0">{{ $user->name }}</h4>
                    <p class="text-muted">สมาชิกตั้งแต่: {{ $user->created_at->format('d/m/Y') }}</p>
                    
                    <div class="d-grid gap-2">
                        <a href="{{ route('profile.edit') }}" 
                           class="btn-fun">
                            <i class="fas fa-edit me-2"></i>แก้ไขโปรไฟล์
                        </a>
                    </div>
                </div>
                
                <!-- LINE Integration Section -->
                <div class="card-body border-top p-4">
                    <h6 class="mb-3"><i class="fab fa-line text-success me-2"></i>การเชื่อมต่อ LINE</h6>
                    
                    @if($user->line_user_id)
                        <div class="d-flex align-items-center mb-3">
                            @if($user->line_picture_url)
                                <img src="{{ $user->line_picture_url }}" alt="LINE Avatar" 
                                     class="rounded-circle me-3" style="width: 40px; height: 40px;">
                            @endif
                            <div>
                                <div class="fw-semibold text-success">
                                    <i class="fas fa-check-circle me-1"></i>เชื่อมต่อแล้ว
                                </div>
                                @if($user->line_display_name)
                                    <small class="text-muted">{{ $user->line_display_name }}</small>
                                @endif
                            </div>
                        </div>
                        
                        <form method="POST" action="{{ route('line.disconnect') }}" 
                              onsubmit="return confirm('คุณต้องการยกเลิกการเชื่อมต่อบัญชี LINE หรือไม่?')">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-unlink me-2"></i>ยกเลิกการเชื่อมต่อ
                            </button>
                        </form>
                    @else
                        <div class="text-center">
                            <div class="text-muted mb-3">
                                <i class="fas fa-times-circle me-1"></i>ยังไม่ได้เชื่อมต่อ
                            </div>
                            <p class="small text-muted mb-3">
                                เชื่อมต่อบัญชี LINE เพื่อรับการแจ้งเตือนการจองและข้อมูลข่าวสารต่างๆ
                            </p>
                            <a href="{{ route('line.connect') }}" class="btn btn-success btn-sm">
                                <i class="fab fa-line me-2"></i>เชื่อมต่อบัญชี LINE
                            </a>
                        </div>
                    @endif
                </div>

                <div class="card-footer bg-light">
                    <div class="row text-center">
                        <div class="col-6 border-end">
                            <div class="h4 mb-0">{{ number_format($bookingsCount) }}</div>
                            <small class="text-muted">การจองทั้งหมด</small>
                        </div>
                        <div class="col-6">
                            <div class="h4 mb-0">฿{{ number_format($totalSpent) }}</div>
                            <small class="text-muted">ยอดรวมทั้งหมด</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ข้อมูลการจองล่าสุดและการแจ้งเตือน -->
        <div class="col-lg-8">
            <!-- การจองล่าสุด -->
            <div class="card-fun shadow-sm mb-4">
                <div class="card-fun-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">การจองล่าสุด</h5>
                    <a href="{{ route('profile.booking-history') }}" class="btn-fun btn-sm">
                        ดูทั้งหมด
                    </a>
                </div>
                <div class="card-body p-4">
                    @if($latestBookings->isEmpty())
                        <p class="text-center text-muted my-3">ยังไม่มีประวัติการจอง</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>รหัสการจอง</th>
                                        <th>กิจกรรม</th>
                                        <th>วันที่</th>
                                        <th>ราคา</th>
                                        <th>สถานะ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($latestBookings as $booking)
                                        <tr>
                                            <td>#{{ $booking->id }}</td>
                                            <td>
                                                @if($booking->activities->isNotEmpty())
                                                    {{ $booking->activities->first()->name }}
                                                    @if($booking->activities->count() > 1)
                                                        <small class="text-muted">และอีก {{ $booking->activities->count() - 1 }} กิจกรรม</small>
                                                    @endif
                                                @else
                                                    <span class="text-muted">ไม่มีกิจกรรม</span>
                                                @endif
                                            </td>
                                            <td>{{ $booking->booking_date->format('d/m/Y') }}</td>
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
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
