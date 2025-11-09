<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>ใบเสนอราคา #{{ $booking->id }}</title>
    <style>
        @font-face {
            font-family: 'THSarabunNew';
            font-style: normal;
            font-weight: normal;
            src: url("{{ storage_path('fonts/THSarabunNew.ttf') }}") format('truetype');
        }
        @font-face {
            font-family: 'THSarabunNew';
            font-style: normal;
            font-weight: bold;
            src: url("{{ storage_path('fonts/THSarabunNew-Bold.ttf') }}") format('truetype');
        }
        @font-face {
            font-family: 'THSarabunNew';
            font-style: italic;
            font-weight: normal;
            src: url("{{ storage_path('fonts/THSarabunNew-Italic.ttf') }}") format('truetype');
        }
        @font-face {
            font-family: 'THSarabunNew';
            font-style: italic;
            font-weight: bold;
            src: url("{{ storage_path('fonts/THSarabunNew-BoldItalic.ttf') }}") format('truetype');
        }
        body {
            font-family: 'THSarabunNew', sans-serif;
            font-size: 16pt;
            line-height: 1.2;
            margin: 10px;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
        }
        .logo {
            max-width: 120px;
            margin-bottom: 5px;
        }
        .company-name {
            font-size: 22pt;
            font-weight: bold;
            margin-bottom: 3px;
        }
        .document-title {
            font-size: 18pt;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .info-section {
            margin-bottom: 10px;
        }
        .info-row {
            margin-bottom: 2px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 4px 6px;
            text-align: left;
            font-size: 14pt;
        }
        th {
            background-color: #f0f0f0;
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .total-section {
            margin-top: 10px;
        }
        .signature-section {
            margin-top: 30px;
            text-align: right;
        }
        .note-section {
            margin-top: 15px;
            font-size: 14pt;
        }
    </style>
</head>
<body>
    <div class="header">
        @if(file_exists(public_path('storage/images/logo.png')))
            <img src="{{ public_path('storage/images/logo.png') }}" class="logo" alt="Logo">
        @endif
        <div class="document-title">ใบเสนอราคา</div>
        <div>{{ $booking->company_address ?? '123 ถนนตัวอย่าง ตำบลตัวอย่าง อำเภอเมือง จังหวัดกรุงเทพ 10000' }}</div>
        <div>โทร: {{ $booking->company_phone ?? '02-xxx-xxxx' }} อีเมล: {{ $booking->company_email ?? 'info@example.com' }}</div>
    </div>

    <div class="info-section">
        <table style="width: 100%; border: none; margin-bottom: 3px;" cellpadding="0" cellspacing="0">
            <tr>
                <td style="border: none; width: 50%;"><strong>เลขที่:</strong> Q{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</td>
                <td style="border: none; width: 50%; text-align: right;"><strong>วันที่:</strong> {{ \Carbon\Carbon::now()->format('d/m/Y') }}</td>
            </tr>
        </table>
        
        <table style="width: 100%; border: none; margin-bottom: 3px;" cellpadding="0" cellspacing="0">
            <tr>
                <td style="border: none; width: 50%;"><strong>โรงเรียน:</strong> {{ $booking->school_name }}</td>
                <td style="border: none; width: 50%; text-align: right;"><strong>ที่อยู่:</strong> ต.{{ $booking->sub_district }} อ.{{ $booking->district }} จ.{{ $booking->province }}</td>
            </tr>
        </table>
        
        <table style="width: 100%; border: none; margin-bottom: 3px;" cellpadding="0" cellspacing="0">
            <tr>
                <td style="border: none; width: 50%;"><strong>ผู้ประสานงาน:</strong> {{ $booking->coordinator_name }}</td>
                <td style="border: none; width: 50%; text-align: right;">
                    @if($booking->line_id)<strong>LINE ID:</strong> {{ $booking->line_id }} &nbsp;&nbsp; @endif<strong>โทรศัพท์:</strong> {{ $booking->phone }}
                </td>
            </tr>
        </table>
        
        <table style="width: 100%; border: none; margin-bottom: 3px;" cellpadding="0" cellspacing="0">
            <tr>
                <td style="border: none; width: 50%;"><strong>วันที่เข้าชม:</strong> {{ $booking->booking_date->format('d/m/Y') }}</td>
                <td style="border: none; width: 50%; text-align: right;">
                    @if($booking->arrival_time)<strong>เวลาที่มาถึง:</strong> {{ $booking->arrival_time }}@endif
                </td>
            </tr>
        </table>
        
        <table style="width: 100%; border: none; margin-bottom: 5px;" cellpadding="0" cellspacing="0">
            <tr>
                <td style="border: none; width: 50%;">
                    <strong>จำนวนนักเรียน:</strong> {{ $booking->student_count }} คน
                    @if($booking->grade_level) &nbsp;&nbsp; <strong>ระดับชั้น:</strong> {{ $booking->grade_level }}@endif
                </td>
                <td style="border: none; width: 50%; text-align: right;">
                    <strong>จำนวนครู:</strong> {{ $booking->teacher_count }} คน &nbsp;&nbsp; <strong>จำนวนผู้ปกครอง:</strong> {{ $booking->parent_count }} คน
                </td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th>รายการ</th>
                <th>จำนวน</th>
                <th>ราคาต่อหน่วย</th>
                <th>ราคารวม</th>
            </tr>
        </thead>
        <tbody>
            <!-- ค่าเข้าชม -->
            @if($booking->student_count > 0)
            <tr>
                <td>ค่าเข้าชม (นักเรียน)</td>
                <td>{{ $booking->student_count }} คน</td>
                <td class="text-right">{{ number_format($booking->student_entry_fee, 2) }}</td>
                <td class="text-right">{{ number_format($booking->student_count * $booking->student_entry_fee, 2) }}</td>
            </tr>
            @endif
            @if($booking->teacher_count > 0)
            <tr>
                <td>ค่าเข้าชม (ครู)</td>
                <td>{{ $booking->teacher_count }} คน</td>
                <td class="text-right">{{ number_format($booking->teacher_entry_fee, 2) }}</td>
                <td class="text-right">{{ number_format($booking->teacher_count * $booking->teacher_entry_fee, 2) }}</td>
            </tr>
            @endif
            @if($booking->parent_count > 0)
            <tr>
                <td>ค่าเข้าชม (ผู้ปกครอง)</td>
                <td>{{ $booking->parent_count }} คน</td>
                <td class="text-right">{{ number_format($booking->parent_entry_fee, 2) }}</td>
                <td class="text-right">{{ number_format($booking->parent_count * $booking->parent_entry_fee, 2) }}</td>
            </tr>
            @endif

            <!-- กิจกรรม -->
            @foreach($booking->activities as $activity)
            <tr>
                <td>{{ $activity->name }}</td>
                <td>{{ $activity->pivot->participant_count }} คน</td>
                <td class="text-right">{{ number_format($activity->pivot->price, 2) }}</td>
                <td class="text-right">{{ number_format($activity->pivot->price * $activity->pivot->participant_count, 2) }}</td>
            </tr>
            @endforeach

            <!-- อาหาร -->
            @foreach($booking->foods as $food)
            <tr>
                <td>{{ $food->name }}</td>
                <td>{{ $food->pivot->quantity }} กล่อง</td>
                <td class="text-right">{{ number_format($food->pivot->price, 2) }}</td>
                <td class="text-right">{{ number_format($food->pivot->price * $food->pivot->quantity, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-right">ราคารวมทั้งสิ้น</th>
                <th class="text-right">{{ number_format($booking->total_price, 2) }}</th>
            </tr>
        </tfoot>
    </table>

    @if($booking->notes)
    <div class="note-section">
        <div style="margin-top: 10px; border: 1px solid #ddd; padding: 8px; background-color: #f9f9f9;">
            <strong>หมายเหตุจากผู้จอง:</strong><br>
            {{ $booking->notes }}
        </div>
    </div>
    @endif
</body>
</html>
