@extends('admin.layouts.app')

@section('title', 'ใบเสนอราคา')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="card-title">ใบเสนอราคา #{{ $booking->id }}</h3>
                <div>
                    <button class="btn btn-success me-2" onclick="window.print()">
                        <i class="fas fa-print me-2"></i>พิมพ์
                    </button>
                    <a href="{{ route('admin.bookings.quotation.download', $booking) }}" 
                       class="btn btn-primary">
                        <i class="fas fa-download me-2"></i>ดาวน์โหลด PDF
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <!-- Header -->
            <div class="text-center mb-4">
                <img src="{{ asset('storage/images/logo.png') }}" alt="Logo" height="100">
                <div class="company-info-editable">
                    <input type="text" class="form-control text-center mb-1 company-address" 
                           value="{{ $booking->company_address ?? '123 ถนนสุขุมวิท กรุงเทพฯ' }}" 
                           placeholder="ที่อยู่บริษัท">
                    <input type="text" class="form-control text-center mb-1 company-phone" 
                           value="{{ $booking->company_phone ?? '092-XXX-XXXX' }}" 
                           placeholder="เบอร์โทรศัพท์">
                    <input type="email" class="form-control text-center company-email" 
                           value="{{ $booking->company_email ?? 'info@childrenscafe.com' }}" 
                           placeholder="อีเมล">
                </div>
            </div>

            <h4 class="text-center mb-4">ใบเสนอราคา</h4>

            <!-- Customer Info -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>ข้อมูลลูกค้า</h5>
                    <table class="table table-borderless">
                        <tr>
                            <th width="150">โรงเรียน:</th>
                            <td>{{ $booking->school_name }}</td>
                        </tr>
                        <tr>
                            <th>ที่อยู่:</th>
                            <td>
                                {{ $booking->sub_district }}, 
                                {{ $booking->district }}, 
                                {{ $booking->province }}
                            </td>
                        </tr>
                        <tr>
                            <th>ผู้ประสานงาน:</th>
                            <td>{{ $booking->coordinator_name }}</td>
                        </tr>
                        <tr>
                            <th>เบอร์โทร:</th>
                            <td>{{ $booking->phone }}</td>
                        </tr>
                        @if($booking->line_id)
                        <tr>
                            <th>LINE ID:</th>
                            <td>{{ $booking->line_id }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
                <div class="col-md-6 text-end">
                    <h5>รายละเอียดการจอง</h5>
                    <table class="table table-borderless">
                        <tr>
                            <th width="150">เลขที่:</th>
                            <td>QT{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</td>
                        </tr>
                        <tr>
                            <th>วันที่:</th>
                            <td>{{ now()->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>วันที่จอง:</th>
                            <td>{{ $booking->booking_date->format('d/m/Y') }}</td>
                        </tr>
                        @if($booking->arrival_time)
                        <tr>
                            <th>เวลาที่มาถึง:</th>
                            <td>{{ $booking->arrival_time }}</td>
                        </tr>
                        @endif
                        @if($booking->grade_level)
                        <tr>
                            <th>ระดับชั้น:</th>
                            <td>{{ $booking->grade_level }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>

            <!-- Activities -->
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th width="50">ลำดับ</th>
                        <th>รายการ</th>
                        <th width="100">จำนวน</th>
                        <th width="150">ราคาต่อหน่วย</th>
                        <th width="150">จำนวนเงิน</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalItems = 0;
                    @endphp

                    <!-- ค่าเข้าพื้นฐาน -->
                    @if($booking->student_count > 0)
                        @php $totalItems++; @endphp
                        <tr>
                            <td class="text-center">{{ $totalItems }}</td>
                            <td>ค่าเข้านักเรียน</td>
                            <td class="text-center">{{ $booking->student_count }}</td>
                            <td class="text-end">
                                <input type="number" class="form-control text-end entry-fee" 
                                       data-type="student"
                                       value="{{ $booking->student_entry_fee }}" 
                                       min="0" step="0.01">
                            </td>
                            <td class="text-end entry-total" data-type="student">
                                {{ number_format($booking->student_count * $booking->student_entry_fee, 2) }}
                            </td>
                        </tr>
                    @endif

                    @if($booking->teacher_count > 0)
                        @php $totalItems++; @endphp
                        <tr>
                            <td class="text-center">{{ $totalItems }}</td>
                            <td>ค่าเข้าครู</td>
                            <td class="text-center">{{ $booking->teacher_count }}</td>
                            <td class="text-end">
                                <input type="number" class="form-control text-end entry-fee" 
                                       data-type="teacher"
                                       value="{{ $booking->teacher_entry_fee }}" 
                                       min="0" step="0.01">
                            </td>
                            <td class="text-end entry-total" data-type="teacher">
                                {{ number_format($booking->teacher_count * $booking->teacher_entry_fee, 2) }}
                            </td>
                        </tr>
                    @endif

                    @if($booking->parent_count > 0)
                        @php $totalItems++; @endphp
                        <tr>
                            <td class="text-center">{{ $totalItems }}</td>
                            <td>ค่าเข้าผู้ปกครอง</td>
                            <td class="text-center">{{ $booking->parent_count }}</td>
                            <td class="text-end">
                                <input type="number" class="form-control text-end entry-fee" 
                                       data-type="parent"
                                       value="{{ $booking->parent_entry_fee }}" 
                                       min="0" step="0.01">
                            </td>
                            <td class="text-end entry-total" data-type="parent">
                                {{ number_format($booking->parent_count * $booking->parent_entry_fee, 2) }}
                            </td>
                        </tr>
                    @endif

                    <!-- กิจกรรม -->
                    @foreach($booking->activities as $activity)
                        @php $totalItems++; @endphp
                        <tr>
                            <td class="text-center">{{ $totalItems }}</td>
                            <td>{{ $activity->name }}</td>
                            <td class="text-center">{{ $activity->pivot->participant_count }}</td>
                            <td class="text-end">{{ number_format($activity->pivot->price, 2) }}</td>
                            <td class="text-end">
                                {{ number_format($activity->pivot->participant_count * $activity->pivot->price, 2) }}
                            </td>
                        </tr>
                    @endforeach

                    <!-- อาหาร -->
                    @if($booking->foods->isNotEmpty())
                        <tr>
                            <td colspan="5" class="table-light">
                                <strong>รายการอาหาร</strong>
                            </td>
                        </tr>
                        @foreach($booking->foods as $food)
                            @php $totalItems++; @endphp
                            <tr>
                                <td class="text-center">{{ $totalItems }}</td>
                                <td>{{ $food->name }}</td>
                                <td class="text-center">{{ $food->pivot->quantity }} กล่อง</td>
                                <td class="text-end">{{ number_format($food->pivot->price, 2) }}</td>
                                <td class="text-end">
                                    {{ number_format($food->pivot->quantity * $food->pivot->price, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">รวมค่าเข้าพื้นฐาน</th>
                        <th class="text-end">{{ number_format(
                            ($booking->student_count * $booking->student_entry_fee) +
                            ($booking->teacher_count * $booking->teacher_entry_fee) +
                            ($booking->parent_count * $booking->parent_entry_fee)
                        , 2) }}</th>
                    </tr>
                    <tr>
                        <th colspan="4" class="text-end">รวมค่ากิจกรรม</th>
                        <th class="text-end">{{ number_format($booking->activities->sum(function($activity) {
                            return $activity->pivot->participant_count * $activity->pivot->price;
                        }), 2) }}</th>
                    </tr>
                    @if($booking->foods->isNotEmpty())
                    <tr>
                        <th colspan="4" class="text-end">รวมค่าอาหาร</th>
                        <th class="text-end">{{ number_format($booking->foods->sum(function($food) {
                            return $food->pivot->quantity * $food->pivot->price;
                        }), 2) }}</th>
                    </tr>
                    @endif
                    <tr>
                        <th colspan="4" class="text-end">รวมทั้งสิ้น</th>
                        <th class="text-end">{{ number_format(
                            $booking->activities->sum(function($activity) {
                                return $activity->pivot->participant_count * $activity->pivot->price;
                            }) +
                            $booking->foods->sum(function($food) {
                                return $food->pivot->quantity * $food->pivot->price;
                            }), 2) }}</th>
                    </tr>
                </tfoot>
            </table>

            <!-- Notes -->
            @if($booking->notes)
            <div class="mt-4">
                <h5>หมายเหตุจากผู้จอง:</h5>
                <p class="mb-0">{{ $booking->notes }}</p>
            </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
@media print {
    .navbar, .sidebar, .card-header, footer {
        display: none !important;
    }
    .card {
        border: none !important;
    }
    .card-body {
        padding: 0 !important;
    }
    .entry-fee {
        border: none;
        background: none;
        pointer-events: none;
    }
    .company-info-editable input {
        border: none;
        background: none;
        pointer-events: none;
        text-align: center;
    }
}

.entry-fee {
    width: 120px;
    display: inline-block;
}

.company-info-editable input {
    border: 1px solid #dee2e6;
    border-radius: 4px;
    padding: 2px 8px;
    margin: 2px 0;
    font-size: 14px;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ดึงข้อมูลจำนวนคนแต่ละประเภท
    const counts = {
        student: {{ $booking->student_count }},
        teacher: {{ $booking->teacher_count }},
        parent: {{ $booking->parent_count }}
    };

    // ดึงข้อมูลราคากิจกรรมและอาหาร
    const activityTotal = {{ $booking->activities->sum(function($activity) {
        return $activity->pivot->participant_count * $activity->pivot->price;
    }) }};

    const foodTotal = {{ $booking->foods->sum(function($food) {
        return $food->pivot->quantity * $food->pivot->price;
    }) ?? 0 }};

    // อัพเดทราคาเมื่อมีการเปลี่ยนแปลงค่าเข้า
    document.querySelectorAll('.entry-fee').forEach(input => {
        input.addEventListener('input', function() {
            const type = this.dataset.type;
            const price = parseFloat(this.value) || 0;
            const total = price * counts[type];
            
            // อัพเดทราคารวมของประเภทนั้น
            const totalCell = document.querySelector(`.entry-total[data-type="${type}"]`);
            totalCell.textContent = total.toLocaleString('th-TH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            // คำนวณราคารวมค่าเข้าพื้นฐานใหม่
            const allEntryFees = document.querySelectorAll('.entry-fee');
            let entryTotal = 0;
            allEntryFees.forEach(fee => {
                const feeType = fee.dataset.type;
                const feePrice = parseFloat(fee.value) || 0;
                entryTotal += feePrice * counts[feeType];
            });

            // อัพเดทราคารวมค่าเข้าพื้นฐาน
            document.querySelector('tfoot tr:first-child th:last-child').textContent = 
                entryTotal.toLocaleString('th-TH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            // อัพเดทราคารวมทั้งสิ้น
            const grandTotal = entryTotal + activityTotal + foodTotal;
            document.querySelector('tfoot tr:last-child th:last-child').textContent = 
                grandTotal.toLocaleString('th-TH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            // ส่งข้อมูลไปอัพเดทในฐานข้อมูล
            updateEntryFee(type, price);
        });
    });

    // อัพเดทข้อมูลบริษัทเมื่อมีการเปลี่ยนแปลง
    document.querySelectorAll('.company-address, .company-phone, .company-email').forEach(input => {
        input.addEventListener('input', function() {
            const field = this.classList.contains('company-address') ? 'address' :
                         this.classList.contains('company-phone') ? 'phone' : 'email';
            updateCompanyInfo(field, this.value);
        });
    });

    // ฟังก์ชันสำหรับส่ง AJAX request เพื่ออัพเดทราคาในฐานข้อมูล
    function updateEntryFee(type, price) {
        fetch('{{ route("admin.bookings.update-entry-fee", ["booking" => $booking->id]) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                type: type,
                price: price
            })
        });
    }

    // ฟังก์ชันสำหรับส่ง AJAX request เพื่ออัพเดทข้อมูลบริษัท
    function updateCompanyInfo(field, value) {
        fetch('{{ route("admin.bookings.update-company-info", ["booking" => $booking->id]) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                field: field,
                value: value
            })
        });
    }
});
</script>
@endpush
@endsection