@extends('admin.layouts.app')

@section('title', 'รายละเอียดการจอง')

@section('content')
@push('styles')
<style>
    /* Booking detail — ensure no white panels in dark mode and emphasize text */
    :root.dark .card, :root.dark .card .card-body {
        background: var(--panel) !important;
        color: var(--text) !important;
        border-color: var(--card-border) !important;
    }

    /* Extremely broad scoped override: if anything inside the booking card remains light, force it dark.
       This is intentionally aggressive but limited to this page's .card only. */
    :root.dark .card *,
    :root.dark .card *::before,
    :root.dark .card *::after {
        background: var(--panel) !important;
        background-color: var(--panel) !important;
        color: var(--text) !important;
        border-color: var(--card-border) !important;
    }

    /* Force table cells and their immediate children dark */
    :root.dark .card table th,
    :root.dark .card table td,
    :root.dark .card table td > * {
        background: transparent !important;
        color: var(--text) !important;
        border-color: rgba(255,255,255,0.03) !important;
    }

    /* Try to darken simple SVG shapes used as placeholders */
    :root.dark .card svg rect,
    :root.dark .card svg path,
    :root.dark .card svg circle {
        fill: var(--panel) !important;
        stroke: rgba(255,255,255,0.04) !important;
    }

    :root.dark .table, :root.dark .table thead th, :root.dark .table tbody td, :root.dark .table tfoot th {
        background: transparent !important;
        color: var(--text) !important;
        border-color: rgba(255,255,255,0.03) !important;
    }

    :root.dark .img-thumbnail {
        background: transparent !important;
        border-color: rgba(255,255,255,0.06) !important;
    }

    :root.dark h5 { color: var(--text) !important; font-weight: 700; }
    :root.dark th { color: var(--text) !important; font-weight: 700; }
    :root.dark .text-muted { color: rgba(255,255,255,0.55) !important; }

    /* Buttons: keep contrast but use softer borders */
    :root.dark .btn-secondary { background: #1f2223 !important; color: var(--text) !important; border-color: rgba(255,255,255,0.04) !important; }
    :root.dark .btn-primary { background: linear-gradient(90deg,var(--primary-caramel),var(--primary-brown)) !important; }

    /* Aggressive fixes for any remaining white boxes inside the booking card */
    :root.dark .card *[style*="white" i],
    :root.dark .card *[style*="#fff" i],
    :root.dark .card *[style*="#ffffff" i],
    :root.dark .card *[style*="rgb(255, 255, 255)" i],
    :root.dark .card *[style*="rgb(255,255,255)" i],
    :root.dark .card [class*="bg-"] {
        background: var(--panel) !important;
        color: var(--text) !important;
        border-color: var(--card-border) !important;
    }

    /* If any placeholder boxes were implemented as plain divs, force them dark */
    :root.dark .card .placeholder,
    :root.dark .card .placeholder-lg,
    :root.dark .card .placeholder-sm {
        background: linear-gradient(180deg, rgba(15,17,18,0.6), rgba(15,17,18,0.6)) !important;
        color: var(--text) !important;
        border: 1px solid rgba(255,255,255,0.04) !important;
    }

    /* Ensure image wrappers and thumbnails inside this card are not bright white */
    :root.dark .card img.img-thumbnail,
    :root.dark .card .img-thumbnail {
        background: var(--panel) !important;
        border-color: rgba(255,255,255,0.06) !important;
        filter: brightness(0.65) contrast(0.95) !important;
    }

    /* As a last resort, neutralize any inline background declarations on elements inside the card */
    :root.dark .card *[style] {
        /* only change backgrounds, leave other style values alone */
        background-color: transparent !important;
    }

    /* Additional catch-alls for common utility classes and readonly inputs */
    :root.dark .card .bg-white,
    :root.dark .card .bg-light,
    :root.dark .card [class*="bg-"] {
        background: var(--panel) !important;
        color: var(--text) !important;
        border-color: var(--card-border) !important;
    }

    :root.dark .card .p-1, :root.dark .card .p-2, :root.dark .card .p-3, :root.dark .card .p-4,
    :root.dark .card .px-1, :root.dark .card .px-2, :root.dark .card .px-3, :root.dark .card .px-4,
    :root.dark .card .py-1, :root.dark .card .py-2, :root.dark .card .py-3, :root.dark .card .py-4 {
        background: var(--panel) !important;
        color: var(--text) !important;
    }

    /* Readonly or disabled inputs often render as plain white boxes */
    :root.dark .card .form-control[readonly],
    :root.dark .card .form-control[disabled],
    :root.dark .card .form-control-plaintext,
    :root.dark .card input[readonly],
    :root.dark .card input[disabled],
    :root.dark .card textarea[readonly],
    :root.dark .card textarea[disabled] {
        background: #121214 !important;
        color: var(--text) !important;
        border-color: rgba(255,255,255,0.06) !important;
    }

    /* Table cell wrappers (div/p/span) sometimes contain the white boxes */
    :root.dark .card table td > div,
    :root.dark .card table td > p,
    :root.dark .card table td > span,
    :root.dark .card table td > strong {
        background: transparent !important;
        color: var(--text) !important;
    }

    /* Inline background declarations specifically target */
    :root.dark .card *[style*="background" i],
    :root.dark .card *[style*="background-color" i] {
        background: var(--panel) !important;
        color: var(--text) !important;
    }
</style>
@endpush
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">รายละเอียดการจอง #{{ $booking->id }}</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5>ข้อมูลการจอง</h5>
                    <table class="table">
                        <tr>
                            <th width="200">สถานะ</th>
                            <td>
                                <form action="{{ route('admin.bookings.update-status', $booking) }}" 
                                      method="POST" 
                                      class="d-flex align-items-center">
                                    @csrf
                                    <select name="status" class="form-select w-auto me-2">
                                        <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>
                                            รอดำเนินการ
                                        </option>
                                        <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>
                                            ยืนยันแล้ว
                                        </option>
                                        <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>
                                            ยกเลิก
                                        </option>
                                    </select>
                                    <button type="submit" class="btn btn-primary">อัพเดท</button>
                                </form>
                            </td>
                        </tr>
                        <tr>
                            <th>วันที่จอง</th>
                            <td>{{ $booking->booking_date->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>เวลาที่มาถึง</th>
                            <td>
                                @if($booking->arrival_time)
                                    {{ $booking->arrival_time }}
                                    @if(!str_contains($booking->arrival_time, 'น.'))
                                        น.
                                    @endif
                                @else
                                    ไม่ระบุ
                                @endif
                                <br>
                                <small class="text-muted">รูปแบบ: HH:MM (เช่น 09:00, 14:30)</small>
                            </td>
                        </tr>
                    </table>

                    <h5 class="mt-4">ข้อมูลโรงเรียน</h5>
                    <table class="table">
                        <tr>
                            <th width="200">ชื่อโรงเรียน</th>
                            <td>{{ $booking->school_name }}</td>
                        </tr>
                        <tr>
                            <th>ที่อยู่</th>
                            <td>
                                {{ $booking->sub_district }}, 
                                {{ $booking->district }}, 
                                {{ $booking->province }}
                            </td>
                        </tr>
                    </table>

                    <h5 class="mt-4">ข้อมูลผู้ประสานงาน</h5>
                    <table class="table">
                        <tr>
                            <th width="200">ชื่อผู้ประสานงาน</th>
                            <td>{{ $booking->coordinator_name }}</td>
                        </tr>
                        <tr>
                            <th>เบอร์โทร</th>
                            <td>{{ $booking->phone }}</td>
                        </tr>
                        <tr>
                            <th>LINE ID</th>
                            <td>{{ $booking->line_id }}</td>
                        </tr>
                    </table>
                </div>

                <div class="col-md-6">
                    <h5>จำนวนผู้เข้าร่วม</h5>
                    <table class="table">
                        <tr>
                            <th width="200">นักเรียน</th>
                            <td>{{ $booking->student_count }} คน</td>
                        </tr>
                        <tr>
                            <th>ระดับชั้น</th>
                            <td>
                                @if($booking->grade_level)
                                    {{ $booking->grade_level }}
                                @else
                                    ไม่ระบุ
                                @endif
                                <br>
                                <small class="text-muted">ตัวอย่าง: ป.1-ป.3, ม.1-ม.3</small>
                            </td>
                        </tr>
                        <tr>
                            <th>ครู</th>
                            <td>{{ $booking->teacher_count }} คน</td>
                        </tr>
                        <tr>
                            <th>ผู้ปกครอง</th>
                            <td>{{ $booking->parent_count }} คน</td>
                        </tr>
                    </table>

                    <h5 class="mt-4">กิจกรรมที่เลือก</h5>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>กิจกรรม</th>
                                <th>จำนวนผู้เข้าร่วม</th>
                                <th>ราคา</th>
                                <th>รวม</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($booking->activities as $activity)
                                <tr>
                                    <td>{{ $activity->name }}</td>
                                    <td>{{ $activity->pivot->participant_count }}</td>
                                    <td>{{ number_format($activity->pivot->price, 2) }}</td>
                                    <td>
                                        {{ number_format($activity->pivot->participant_count * $activity->pivot->price, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3">รวมทั้งสิ้น</th>
                                <th>{{ number_format($booking->total_price, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>

                    @if($booking->notes)
                        <h5 class="mt-4">หมายเหตุ</h5>
                        <p>{{ $booking->notes }}</p>
                    @endif

                    @if($booking->foods->isNotEmpty())
                    <h5 class="mt-4">อาหารที่สั่ง</h5>
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="width: 80px">รูปภาพ</th>
                                <th>รายการ</th>
                                <th>จำนวน</th>
                                <th>ราคา/กล่อง</th>
                                <th>รวม</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($booking->foods as $food)
                                <tr>
                                    <td>
                                        @if($food->primaryImage)
                                            <img src="{{ \Illuminate\Support\Facades\Storage::url($food->primaryImage->image_path) }}" 
                                                 alt="{{ $food->name }}"
                                                 class="img-thumbnail"
                                                 style="max-width: 60px; height: 60px; object-fit: cover;"
                                                 onerror="this.src='{{ asset('images/no-image.png') }}'">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center bg-light rounded" 
                                                 style="width: 60px; height: 60px;">
                                                <i class="fas fa-utensils text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $food->name }}</td>
                                    <td>{{ $food->pivot->quantity }} กล่อง</td>
                                    <td>{{ number_format($food->pivot->price, 2) }}</td>
                                    <td>
                                        {{ number_format($food->pivot->quantity * $food->pivot->price, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4">รวมค่าอาหาร</th>
                                <th>
                                    {{ number_format($booking->foods->sum(function($food) {
                                        return $food->pivot->quantity * $food->pivot->price;
                                    }), 2) }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                    @endif
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>กลับ
                </a>
                <a href="{{ route('admin.bookings.quotation', $booking) }}" class="btn btn-primary">
                    <i class="fas fa-file-invoice me-2"></i>ใบเสนอราคา
                </a>
            </div>
        </div>
    </div>
</div>
@endsection