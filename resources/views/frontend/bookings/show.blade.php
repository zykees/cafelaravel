@extends('frontend.layouts.app')

@section('title', 'แก้ไขการจอง')

@push('styles')
<style>
/* Loading Screen Styles */
.fullscreen-loader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #A0673A 0%, #D4955A 50%, #6B4423 100%);
    z-index: 9999;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    transition: opacity 0.5s ease-out, visibility 0.5s ease-out;
}

.fullscreen-loader.hidden {
    opacity: 0;
    visibility: hidden;
}

.loader-content {
    text-align: center;
    color: white;
}

.loader-logo {
    width: 80px;
    height: 80px;
    margin-bottom: 2rem;
    animation: pulse 2s infinite;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 2rem;
}

.loader-text {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 1rem;
    animation: fadeInOut 2s infinite;
}

.loader-subtext {
    font-size: 1rem;
    opacity: 0.8;
    margin-bottom: 2rem;
}

.loader-spinner {
    width: 60px;
    height: 60px;
    border: 4px solid rgba(255,255,255,0.3);
    border-top: 4px solid white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto;
}

.loader-progress {
    width: 300px;
    height: 4px;
    background: rgba(255,255,255,0.3);
    border-radius: 2px;
    margin: 2rem auto 0;
    overflow: hidden;
}

.loader-progress-bar {
    width: 0%;
    height: 100%;
    background: linear-gradient(90deg, #fff, #f0f0f0);
    border-radius: 2px;
    animation: progressFill 3s ease-out forwards;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.1); opacity: 0.7; }
}

@keyframes fadeInOut {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes progressFill {
    0% { width: 0%; }
    20% { width: 25%; }
    40% { width: 50%; }
    60% { width: 75%; }
    80% { width: 90%; }
    95% { width: 98%; }
    100% { width: 100%; }
}

.booking-content {
    position: relative;
    z-index: 1;
    padding-top: 56px; /* ลดระยะห่างจาก navbar เล็กน้อย */
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.8s ease-in, visibility 0.8s ease-in;
}

.booking-content.loaded {
    opacity: 1;
    visibility: visible;
}

/* Ensure navbar stays visible during loading */
.navbar {
    z-index: 10000 !important;
}

.navbar {
    position: fixed !important;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1030;
}

main {
    position: relative;
    z-index: 1;
}

/* Page-specific override: allow main content to size to its children so footer sits
   directly after the form when the page content is short. This prevents a large
   empty gap caused by the global min-height set in layout. */
.main-content {
    min-height: auto !important;
    padding-bottom: 1rem; /* small breathing room above footer */
}

/* Booking header theme: use warm gradient like site theme instead of Bootstrap blue */
.booking-card-header {
    background: var(--gradient-primary);
    color: var(--text-white);
    border-top-left-radius: calc(var(--radius-lg) - 2px);
    border-top-right-radius: calc(var(--radius-lg) - 2px);
    padding: 1rem 1.25rem;
    box-shadow: 0 4px 12px rgba(160,103,58,0.12);
}

@media (max-width: 576px) {
    .booking-card-header h4 { font-size: 1.05rem; }
}

/* Enhanced form styling with better color contrast */
.form-control::placeholder {
    color: #adb5bd !important;
    opacity: 0.6;
    font-style: normal;
}

.form-control:focus::placeholder {
    color: #ced4da !important;
    opacity: 0.5;
}

.form-select option:first-child {
    color: #adb5bd;
    font-style: normal;
}

.form-text.text-muted {
    color: #6c757d !important;
    font-size: 0.875rem;
    font-weight: 400;
    margin-top: 0.25rem;
}

.form-label {
    color: #212529 !important;
    font-weight: 500;
    margin-bottom: 0.5rem;
}

.form-label .text-danger {
    color: #dc3545 !important;
}

/* Enhanced validation styling */
.is-invalid {
    border-color: #dc3545 !important;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
}

.invalid-feedback {
    color: #dc3545 !important;
    font-weight: 400;
}

.validation-error {
    color: #dc3545 !important;
    font-weight: 400;
    font-size: 0.875rem;
}

/* Focus states */
.form-control:focus,
.form-select:focus {
    border-color: #86b7fe !important;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25) !important;
}

/* Table styling improvements */
.table-bordered th,
.table-bordered td {
    border-color: #dee2e6 !important;
}

.table-light {
    background-color: #f8f9fa !important;
    color: #212529 !important;
}

/* Button styling consistency */
.btn-secondary {
    background: var(--gradient-secondary, linear-gradient(135deg, #6B4423 0%, #A0673A 100%)) !important;
    border: none !important;
    color: white !important;
}

.btn-secondary:hover {
    background: var(--gradient-primary, linear-gradient(135deg, #A0673A 0%, #D4955A 100%)) !important;
    transform: translateY(-1px);
}

.btn-outline-secondary {
    border-color: #A0673A !important;
    color: #A0673A !important;
}

.btn-outline-secondary:hover {
    background-color: #A0673A !important;
    border-color: #A0673A !important;
    color: white !important;
}

/* Animation สำหรับการเพิ่ม/ลบ rows */
.fade-in {
    animation: slideInFade 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    opacity: 1 !important;
    transform: translateY(0) !important;
}

@keyframes slideInFade {
    from { 
        opacity: 0; 
        transform: translateY(-15px) scale(0.95); 
    }
    to { 
        opacity: 1; 
        transform: translateY(0) scale(1); 
    }
}

.fade-out {
    animation: slideOutFade 0.3s cubic-bezier(0.55, 0.055, 0.675, 0.19);
    opacity: 0 !important;
    transform: translateY(-10px) scale(0.95) !important;
}

@keyframes slideOutFade {
    from { 
        opacity: 1; 
        transform: translateY(0) scale(1); 
    }
    to { 
        opacity: 0; 
        transform: translateY(-15px) scale(0.9); 
    }
}

/* Ensure text visibility during animations */
.fade-in td,
.fade-out td {
    opacity: inherit;
    color: inherit;
}

/* Smooth transitions for interactive elements */
.table tbody tr {
    transition: background-color 0.2s ease, transform 0.2s ease;
}

.table tbody tr:hover {
    background-color: rgba(0,0,0,0.02);
    transform: translateY(-1px);
}

/* Highlight เมื่อราคาเปลี่ยน */
.price-updated {
    background-color: #d4edda !important;
    transition: background-color 1s ease-out;
}

/* Improved table styling */
.table-responsive table {
    margin-bottom: 0;
}

.table-responsive {
    border-radius: 0.375rem;
    overflow: visible; /* Changed from hidden to visible */
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    margin-bottom: 1.5rem; /* Increased margin */
    position: relative;
    z-index: 1;
}

/* Fixed table layout to prevent shifting */
#selectedActivities,
#selectedFoods {
    table-layout: fixed;
    width: 100%;
}

/* Prevent table overflow issues */
.table-responsive .table {
    overflow: visible;
}

/* Ensure proper spacing between sections */
.mb-4 {
    margin-bottom: 2rem !important;
}

/* Better input group styling */
.input-group-sm .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
    border: 1px solid #dee2e6;
}

.input-group-sm .form-control {
    border: 1px solid #dee2e6;
}

/* Hover effects for interactive elements */
.btn-outline-secondary:hover {
    background-color: #6c757d;
    border-color: #6c757d;
    color: #fff;
}

.remove-activity:hover,
.remove-food:hover {
    background-color: #dc3545 !important;
    border-color: #dc3545 !important;
    transform: scale(1.05);
}

/* Image styling improvements */
.img-thumbnail {
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    transition: transform 0.2s ease;
}

.img-thumbnail:hover {
    transform: scale(1.1);
}

/* Style สำหรับปุ่มที่ใช้บ่อย */
.btn-action {
    transition: all 0.2s ease;
}

.btn-action:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

/* Card shadows */
.card {
    transition: box-shadow 0.2s ease;
}

.card:hover {
    box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
}

/* Input group styling */
.input-group-sm .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

/* Table responsive improvements */
.table-responsive {
    border-radius: 0.375rem;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

/* Loading state */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

.loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 20px;
    height: 20px;
    margin: -10px 0 0 -10px;
    border: 2px solid #007bff;
    border-radius: 50%;
    border-top-color: transparent;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}
</style>
@endpush

@section('content')
<!-- Preload fonts/icons and critical loader CSS so loader renders & animates with correct font/icons immediately -->
<!-- Preconnect and load Itim Google Font early -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Itim&display=swap" rel="stylesheet">
<!-- Preload Font Awesome CSS and apply onload to avoid render-blocking -->
<link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style" onload="this.rel='stylesheet'">
<noscript><link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"></noscript>
<style>
/* Critical loader CSS (inline so it is available before external stylesheets) */
.fullscreen-loader{position:fixed;top:0;left:0;width:100%;height:100%;background:linear-gradient(135deg,#A0673A 0%,#D4955A 50%,#6B4423 100%);z-index:99999;display:flex;flex-direction:column;justify-content:center;align-items:center;transition:opacity .4s ease-out,visibility .4s ease-out}
.fullscreen-loader.hidden{opacity:0;visibility:hidden}
.loader-content{color:#fff;text-align:center}
.loader-logo{width:80px;height:80px;margin:0 auto 2rem;border-radius:50%;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,0.08);animation:pulse 1.8s infinite}
.loader-text{font-size:1.5rem;font-weight:600;margin-bottom:1rem;animation:fadeInOut 1.8s infinite;font-family:'Itim', 'Noto Sans Thai', sans-serif}
.loader-subtext{font-family:'Itim', 'Noto Sans Thai', sans-serif}
.loader-spinner{width:60px;height:60px;border:4px solid rgba(255,255,255,.25);border-top:4px solid #fff;border-radius:50%;animation:spin 1s linear infinite;margin:0 auto 1rem}
.loader-progress{width:300px;height:4px;background:rgba(255,255,255,.25);border-radius:2px;margin:1rem auto 0;overflow:hidden}
.loader-progress-bar{width:0%;height:100%;background:linear-gradient(90deg,#fff,#f0f0f0);border-radius:2px;animation:progressFill 1.5s ease-out forwards}
@keyframes spin{0%{transform:rotate(0deg)}100%{transform:rotate(360deg)}}
@keyframes progressFill{0%{width:0%}50%{width:60%}80%{width:90%}100%{width:100%}}
@keyframes pulse{0%,100%{transform:scale(1);opacity:1}50%{transform:scale(1.08);opacity:.85}}
@keyframes fadeInOut{0%,100%{opacity:1}50%{opacity:.8}}
</style>

<!-- Fullscreen Loading Screen -->
<div id="fullscreenLoader" class="fullscreen-loader" style="position:fixed;top:0;left:0;width:100%;height:100%;background:linear-gradient(135deg,#A0673A 0%,#D4955A 50%,#6B4423 100%);z-index:99999;display:flex;flex-direction:column;justify-content:center;align-items:center;">
    <div class="loader-content" style="text-align:center;color:#fff;">
        <div class="loader-logo" style="width:80px;height:80px;margin:0 auto 2rem;border-radius:50%;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,0.08);">
            <i class="fas fa-graduation-cap fa-3x"></i>
        </div>
        <div class="loader-text" id="loaderText" style="font-size:1.5rem;font-weight:600;margin-bottom:1rem;color:#fff;">กำลังโหลดข้อมูลการจอง</div>
        <div class="loader-subtext" style="font-size:1rem;opacity:0.85;margin-bottom:2rem;color:#fff;">ระบบกำลังเตรียมข้อมูลสำหรับการแก้ไขการจองของท่าน</div>
        <div class="loader-spinner" style="width:60px;height:60px;border:4px solid rgba(255,255,255,0.25);border-top:4px solid #fff;border-radius:50%;animation:spin 1s linear infinite;margin:0 auto 1rem;"></div>
        <div class="loader-progress" style="width:300px;height:4px;background:rgba(255,255,255,0.25);border-radius:2px;margin:1rem auto 0;overflow:hidden;">
            <div class="loader-progress-bar" style="width:0%;height:100%;background:linear-gradient(90deg,#fff,#f0f0f0);border-radius:2px;animation:progressFill 1.5s ease-out forwards;"></div>
        </div>
        <div style="margin-top:2rem;font-size:0.9rem;opacity:0.8;color:#fff;">
            <i class="fas fa-shield-alt me-2"></i>ข้อมูลของท่านได้รับการคุ้มครอง
        </div>
    </div>
</div>

<!-- Booking content hidden by inline style to avoid flashing raw HTML before loader styling loads -->
<div class="booking-content" id="bookingContent" style="opacity:0;visibility:hidden;">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm mb-4">
                <div class="card-header booking-card-header">
                    <h4 class="mb-0">แก้ไขรายละเอียดการจอง</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('bookings.update', $booking->id) }}" method="POST" id="bookingForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- ข้อมูลโรงเรียน -->
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2">ข้อมูลโรงเรียน</h5>
                            
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label for="school_name" class="form-label">ชื่อโรงเรียนหรือสถานศึกษา <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('school_name') is-invalid @enderror" 
                                           id="school_name" name="school_name" 
                                           value="{{ old('school_name', $booking->school_name) }}" 
                                           placeholder="เช่น โรงเรียนบ้านสวน วิทยาลัยเทคนิคกรุงเทพ" maxlength="255" 
                                           oninput="if(this.value.length > 255) this.value = this.value.substring(0, 255);"
                                           onpaste="setTimeout(() => { if(this.value.length > 255) this.value = this.value.substring(0, 255); }, 10);" required>
                                    @error('school_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">ระบุชื่อโรงเรียนหรือสถานศึกษาเต็ม (3-255 ตัวอักษร)</small>
                                </div>

                                <div class="col-md-4">
                                    <label for="province_id" class="form-label">จังหวัด <span class="text-danger">*</span></label>
                                    <select class="form-select @error('province_id') is-invalid @enderror" 
                                            id="province_id" name="province_id" required>
                                        <option value="">-- เลือกจังหวัด --</option>
                                        @foreach($provinces as $province)
                                            <option value="{{ $province->id }}" {{ $province->name_th === $booking->province ? 'selected' : '' }}>
                                                {{ $province->name_th }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('province_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">เลือกจังหวัดที่ตั้งของโรงเรียน</small>
                                </div>

                                <div class="col-md-4">
                                    <label for="district_id" class="form-label">อำเภอ/เขต <span class="text-danger">*</span></label>
                                    <select class="form-select @error('district_id') is-invalid @enderror" 
                                            id="district_id" name="district_id" required>
                                        <option value="">-- เลือกอำเภอ/เขต --</option>
                                        @foreach($districts as $district)
                                            <option value="{{ $district->id }}" {{ $district->name_th === $booking->district ? 'selected' : '' }}>
                                                {{ $district->name_th }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('district_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">เลือกอำเภอหรือเขต</small>
                                </div>

                                <div class="col-md-4">
                                    <label for="sub_district_id" class="form-label">ตำบล/แขวง <span class="text-danger">*</span></label>
                                    <select class="form-select @error('sub_district_id') is-invalid @enderror" 
                                            id="sub_district_id" name="sub_district_id" required>
                                        <option value="">-- เลือกตำบล/แขวง --</option>
                                        @foreach($subDistricts as $subDistrict)
                                            <option value="{{ $subDistrict->id }}" {{ $subDistrict->name_th === $booking->sub_district ? 'selected' : '' }}>
                                                {{ $subDistrict->name_th }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('sub_district_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">เลือกตำบลหรือแขวง</small>
                                </div>

                                <div class="col-md-12">
                                    <label for="coordinator_name" class="form-label">ชื่อผู้ประสานงาน <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('coordinator_name') is-invalid @enderror" 
                                           id="coordinator_name" name="coordinator_name" 
                                           value="{{ old('coordinator_name', $booking->coordinator_name) }}" 
                                           placeholder="เช่น คุณสมชาย ใจดี, อาจารย์สุมาลี ศรีสุข" maxlength="255" 
                                           oninput="if(this.value.length > 255) this.value = this.value.substring(0, 255);"
                                           onpaste="setTimeout(() => { if(this.value.length > 255) this.value = this.value.substring(0, 255); }, 10);" required>
                                    @error('coordinator_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">ระบุชื่อ-นามสกุล ของผู้ประสานงานการจอง (2-255 ตัวอักษร)</small>
                                </div>

                                <div class="col-md-6">
                                    <label for="phone" class="form-label">เบอร์โทรศัพท์ <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" name="phone" 
                                           value="{{ old('phone', $booking->phone) }}" 
                                           placeholder="เช่น 0812345678" maxlength="10"
                                           pattern="[0-9]{10}" 
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '').substring(0,10);"
                                           onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                           onpaste="setTimeout(() => { this.value = this.value.replace(/[^0-9]/g, '').substring(0,10); }, 10);" required>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">ใส่เบอร์โทร 10 หลัก (ตัวเลขเท่านั้น)</small>
                                </div>

                                <div class="col-md-6">
                                    <label for="line_id" class="form-label">LINE ID <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('line_id') is-invalid @enderror" 
                                           id="line_id" name="line_id" 
                                           value="{{ old('line_id', $booking->line_id) }}" 
                                           placeholder="เช่น somchai123, user.name, หรือข้อความใดๆ" maxlength="50" 
                                           oninput="if(this.value.length > 50) this.value = this.value.substring(0, 50);"
                                           onpaste="setTimeout(() => { if(this.value.length > 50) this.value = this.value.substring(0, 50); }, 10);" required>
                                    @error('line_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">ระบุ LINE ID หรือข้อความสำหรับติดต่อ (ไม่เกิน 50 ตัวอักษร)</small>
                                </div>
                            </div>
                        </div>

                        <!-- ข้อมูลการเข้าร่วม -->
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2">ข้อมูลการเข้าร่วม</h5>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="booking_date" class="form-label">วันที่เข้าร่วมกิจกรรม <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('booking_date') is-invalid @enderror" 
                                           id="booking_date" name="booking_date" 
                                           value="{{ old('booking_date', $booking->booking_date->format('Y-m-d')) }}"
                                           min="{{ date('Y-m-d', strtotime('+1 day')) }}" 
                                           max="{{ date('Y-m-d', strtotime('+3 months')) }}" required>
                                    @error('booking_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">เลือกวันที่ระหว่างวันพรุ่งนี้ถึง 3 เดือนข้างหน้า</small>
                                </div>

                                <div class="col-md-6">
                                    <label for="arrival_time" class="form-label">เวลาที่คาดว่าจะมาถึง</label>
                                    <input type="text" class="form-control @error('arrival_time') is-invalid @enderror" 
                                           id="arrival_time" name="arrival_time" 
                                           value="{{ old('arrival_time', $booking->arrival_time) }}"
                                           placeholder="เช่น 09:30, 13:00, 14:15, เช้า, บ่าย" maxlength="10">
                                    @error('arrival_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">ระบุเวลาหรือช่วงเวลาที่คาดว่าจะมาถึง (ไม่เกิน 10 ตัวอักษร) หรือเว้นว่างไว้</small>
                                </div>

                                <div class="col-md-6">
                                    <label for="student_count" class="form-label">จำนวนนักเรียน</label>
                                    <input type="number" class="form-control @error('student_count') is-invalid @enderror" 
                                           id="student_count" name="student_count" 
                                           value="{{ old('student_count', $booking->student_count) }}" 
                                           min="0" max="1000" step="1"
                                           placeholder="เช่น 30, 50, 120 (ไม่บังคับ)"
                                           oninput="
                                               this.value = this.value.replace(/[^0-9]/g, '');
                                               if(parseInt(this.value) > 1000) this.value = 1000;
                                               if(parseInt(this.value) < 0) this.value = '';
                                           "
                                           onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                           onpaste="setTimeout(() => { 
                                               this.value = this.value.replace(/[^0-9]/g, '');
                                               if(parseInt(this.value) > 1000) this.value = 1000;
                                           }, 10);">
                                    @error('student_count')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">ระบุจำนวนนักเรียนที่เข้าร่วม (0-1,000 คน) หรือเว้นว่างไว้</small>
                                </div>

                                <div class="col-md-6">
                                    <label for="grade_level" class="form-label">ระดับชั้น</label>
                                    <input type="text" class="form-control @error('grade_level') is-invalid @enderror" 
                                           id="grade_level" name="grade_level"
                                           value="{{ old('grade_level', $booking->grade_level) }}"
                                           placeholder="เช่น ป.1-ป.3, ม.4-ม.6, อนุบาล 2 (ไม่บังคับ)" maxlength="20" 
                                           oninput="if(this.value.length > 20) this.value = this.value.substring(0, 20);"
                                           onpaste="setTimeout(() => { if(this.value.length > 20) this.value = this.value.substring(0, 20); }, 10);">
                                    @error('grade_level')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">ระบุระดับชั้นของนักเรียน (สามารถใช้ตัวย่อได้) หรือเว้นว่างไว้</small>
                                </div>

                                <div class="col-md-6">
                                    <label for="teacher_count" class="form-label">จำนวนครู</label>
                                    <input type="number" class="form-control @error('teacher_count') is-invalid @enderror" 
                                           id="teacher_count" name="teacher_count" 
                                           value="{{ old('teacher_count', $booking->teacher_count) }}"
                                           placeholder="(ไม่บังคับ)" min="0" max="100"
                                           oninput="if(this.value < 0) this.value = 0; if(this.value > 100) this.value = 100;"
                                           onchange="if(this.value < 0) this.value = 0; if(this.value > 100) this.value = 100;">
                                    @error('teacher_count')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">ระบุจำนวนครูและบุคลากรที่เข้าร่วม (0-100 คน) หรือเว้นว่างไว้</small>
                                </div>

                                <div class="col-md-6">
                                    <label for="parent_count" class="form-label">จำนวนผู้ปกครอง</label>
                                    <input type="number" class="form-control @error('parent_count') is-invalid @enderror" 
                                           id="parent_count" name="parent_count" 
                                           value="{{ old('parent_count', $booking->parent_count) }}"
                                           placeholder="(ไม่บังคับ)" min="0" max="200"
                                           oninput="if(this.value < 0) this.value = 0; if(this.value > 200) this.value = 200;"
                                           onchange="if(this.value < 0) this.value = 0; if(this.value > 200) this.value = 200;">
                                    @error('parent_count')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">ระบุจำนวนผู้ปกครองที่เข้าร่วม (0-200 คน) หรือเว้นว่างไว้</small>
                                </div>
                            </div>
                        </div>

                        <!-- กิจกรรมและอาหาร -->
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2">เลือกกิจกรรมและอาหาร</h5>
                            
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="activity" class="form-label">เลือกกิจกรรม</label>
                                    <div class="input-group">
                                        <select class="form-select" id="activity">
                                            <option value="">เลือกกิจกรรม</option>
                                            @foreach($activities as $activity)
                                                <option value="{{ $activity->id }}" 
                                                        data-price="{{ $activity->price }}">
                                                    {{ $activity->name }} ({{ number_format($activity->price) }} บาท/คน)
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="button" class="btn btn-secondary" id="addActivity">
                                            <i class="fas fa-plus"></i> เพิ่มกิจกรรม
                                        </button>
                                    </div>
                                    <small class="text-muted">เลือกกิจกรรมที่ต้องการเพิ่มในการจอง</small>
                                </div>

                                <div class="col-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="selectedActivities">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>กิจกรรม</th>
                                                    <th>ราคา/คน</th>
                                                    <th>จำนวนคน</th>
                                                    <th>ราคารวม</th>
                                                    <th>จัดการ</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($booking->activities as $activity)
                                                <tr data-activity-id="{{ $activity->id }}">
                                                    <td>
                                                        {{ $activity->name }}
                                                        <input type="hidden" name="activities[]" value="{{ $activity->id }}">
                                                    </td>
                                                    <td>{{ number_format($activity->price) }} บาท</td>
                                                    <td>
                                                        <div class="input-group input-group-sm" style="width: 120px;">
                                                            <button type="button" class="btn btn-outline-secondary decrease-participants">-</button>
                                                            <input type="number" class="form-control text-center activity-participants" 
                                                                   name="activity_participants[]" 
                                                                   value="{{ $activity->pivot->participant_count }}" min="1"
                                                                   data-price="{{ $activity->price }}">
                                                            <button type="button" class="btn btn-outline-secondary increase-participants">+</button>
                                                        </div>
                                                    </td>
                                                    <td class="activity-total">
                                                        {{ number_format($activity->price * $activity->pivot->participant_count) }} บาท
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-danger btn-sm remove-activity">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="3" class="text-end fw-bold">รวม</td>
                                                    @php
                                                        $activityTotal = 0;
                                                        foreach($booking->activities as $a) {
                                                            $activityTotal += ($a->price * ($a->pivot->participant_count ?? 0));
                                                        }
                                                    @endphp
                                                    <td id="totalPrice" class="fw-bold">{{ number_format($activityTotal) }} บาท</td>
                                                    <td></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>

                                    <!-- Food Section -->
                                <div class="col-12 mt-4">
                                    <h5 class="border-bottom pb-2">เลือกอาหาร</h5>
                                    <div class="input-group">
                                        <select class="form-select" id="food">
                                            <option value="">เลือกอาหาร</option>
                                            @foreach($foods as $food)
                                                <option value="{{ $food->id }}" 
                                                        data-price="{{ $food->price }}"
                                                        data-name="{{ $food->name }}"
                                                        data-image="{{ $food->primaryImage ? (str_starts_with($food->primaryImage->image_path, 'http') ? $food->primaryImage->image_path : (request()->secure() ? 'https://' : 'http://') . request()->getHost() . '/storage/' . ltrim($food->primaryImage->image_path, '/')) : (request()->secure() ? 'https://' : 'http://') . request()->getHost() . '/images/no-image.png' }}">
                                                    {{ $food->name }} ({{ number_format($food->price) }} บาท/กล่อง)
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="button" class="btn btn-secondary" id="addFood">
                                            <i class="fas fa-plus"></i> เพิ่มอาหาร
                                        </button>
                                    </div>
                                    <small class="text-muted">เลือกอาหารที่ต้องการสำหรับการจองทัศนศึกษา</small>
                                </div>

                                <div class="col-12 mt-3">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="selectedFoods">
                                            <thead class="table-light">
                                                <tr>
                                                    <th width="80px">รูป</th>
                                                    <th>รายการอาหาร</th>
                                                    <th width="120px">ราคา/กล่อง</th>
                                                    <th width="150px">จำนวน</th>
                                                    <th width="120px">ราคารวม</th>
                                                    <th width="80px">จัดการ</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($booking->foods as $food)
                                                <tr data-food-id="{{ $food->id }}">
                                                    <td>
                                                        <img src="{{ $food->primaryImage ? (str_starts_with($food->primaryImage->image_path, 'http') ? $food->primaryImage->image_path : (request()->secure() ? 'https://' : 'http://') . request()->getHost() . '/storage/' . ltrim($food->primaryImage->image_path, '/')) : (request()->secure() ? 'https://' : 'http://') . request()->getHost() . '/images/no-image.png' }}" 
                                                             alt="{{ $food->name }}"
                                                             class="img-thumbnail"
                                                             style="max-width: 60px;">
                                                    </td>
                                                    <td>
                                                        {{ $food->name }}
                                                        <input type="hidden" name="foods[]" value="{{ $food->id }}">
                                                    </td>
                                                    <td>{{ number_format($food->price) }} บาท</td>
                                                    <td>
                                                        <div class="input-group input-group-sm">
                                                            <button type="button" class="btn btn-outline-secondary decrease-quantity">-</button>
                                                            <input type="number" class="form-control text-center food-quantity" 
                                                                   name="food_quantities[]" 
                                                                   value="{{ $food->pivot->quantity }}" min="1" max="500" style="width: 60px"
                                                                   data-price="{{ $food->price }}">
                                                            <button type="button" class="btn btn-outline-secondary increase-quantity">+</button>
                                                        </div>
                                                    </td>
                                                    <td class="food-total">
                                                        {{ number_format($food->price * $food->pivot->quantity) }} บาท
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-danger btn-sm remove-food">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="4" class="text-end fw-bold">รวม</td>
                                                        @php
                                                            $foodTotal = 0;
                                                            foreach($booking->foods as $f) {
                                                                $foodTotal += ($f->price * ($f->pivot->quantity ?? 0));
                                                            }
                                                        @endphp
                                                        <td id="totalFoodPrice" class="fw-bold">{{ number_format($foodTotal) }} บาท</td>
                                                    <td></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label for="notes" class="form-label">หมายเหตุ</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                                              id="notes" name="notes" rows="3"
                                              placeholder="เช่น ขอให้จัดเก้าอี้เพิ่ม, มีเด็กพิเศษ 2 คน, ขอห้องปรับอากาศ (ไม่บังคับ)" 
                                              maxlength="1000"
                                              oninput="if(this.value.length > 1000) this.value = this.value.substring(0, 1000);"
                                              onpaste="setTimeout(() => { if(this.value.length > 1000) this.value = this.value.substring(0, 1000); }, 10);">{{ old('notes', $booking->notes) }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">ระบุข้อความเพิ่มเติม เช่น ความต้องการพิเศษ คำขอ หรือข้อสังเกต (สูงสุด 1,000 ตัวอักษร) หรือเว้นว่างไว้</small>
                                </div>
                            </div>
                        </div>

                        
                        <div class="text-center">
                            <a href="{{ route('profile.booking-history') }}" class="btn btn-secondary btn-lg me-3">
                                <i class="fas fa-arrow-left me-2"></i> กลับไปประวัติการจอง
                            </a>
                            <button type="submit" class="btn btn-secondary btn-lg" id="submitBtn">
                                <i class="fas fa-save me-2"></i> บันทึกการแก้ไข
                            </button>
                        </div>
                        
                        <div class="text-center mt-3">
                            <small class="text-muted">
                                ข้อมูลของท่านจะได้รับการคุ้มครองและใช้เพื่อการติดต่อประสานงานเท่านั้น<br>
                                หากมีข้อสงสัย กรุณาติดต่อเจ้าหน้าที่
                            </small>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Server flash messages (from Laravel session)
    const SERVER_SUCCESS = {!! json_encode(session('success') ?: null) !!};
    const SERVER_ERROR = {!! json_encode(session('error') ?: null) !!};
    // Loading Screen Management
    const loader = document.getElementById('fullscreenLoader');
    const bookingContent = document.getElementById('bookingContent');
    const loaderText = document.getElementById('loaderText');

    // Track stylesheet and font readiness so we don't reveal the form before
    // main CSS and webfonts are available (prevents FOUC). We'll use a
    // Promise-based approach with a safe timeout fallback.
    let cssReady = false;
    let fontsReady = false;
    const cssLoadTimeout = 2000; // ms fallback
    const fontsLoadTimeout = 1500; // ms fallback

    function waitForStylesheets(timeout = cssLoadTimeout) {
        const links = Array.from(document.querySelectorAll('link[rel="stylesheet"]'));
        if (!links.length) return Promise.resolve();
        const promises = links.map(link => new Promise(res => {
            // If already loaded (sheet available), resolve immediately
            try {
                if (link.sheet) return res();
            } catch (e) {
                // Accessing cross-origin stylesheet may throw; assume it's loading.
            }
            const onLoad = () => { cleanup(); res(); };
            const onError = () => { cleanup(); res(); };
            const cleanup = () => {
                link.removeEventListener('load', onLoad);
                link.removeEventListener('error', onError);
            };
            link.addEventListener('load', onLoad);
            link.addEventListener('error', onError);
            // Fallback timeout
            setTimeout(() => { cleanup(); res(); }, timeout);
        }));
        return Promise.all(promises);
    }

    function waitForFonts(timeout = fontsLoadTimeout) {
        if (document.fonts && document.fonts.ready) {
            // Create a timeout fallback in case fonts hang
            return Promise.race([
                document.fonts.ready,
                new Promise(res => setTimeout(res, timeout))
            ]);
        }
        return Promise.resolve();
    }

    const stylesAndFontsPromise = Promise.all([
        waitForStylesheets(),
        waitForFonts()
    ]).then(() => {
        cssReady = true;
        fontsReady = true;
        // If initialization and minimum time already done, hide loader
        if (initializationComplete && minimumLoadTimeComplete) {
            hideLoader();
        }
    });

    // Additionally, explicitly load Itim via FontFace API where possible so
    // the font is available immediately for the loader text. If the browser
    // doesn't support FontFace constructor for remote fonts, falling back to
    // the stylesheet preload above will still help.
    (function ensureItimFont() {
        try {
            if (window.FontFace) {
                const itim = new FontFace('Itim', "url('https://fonts.gstatic.com/s/itim/v10/H9cX5...') format('woff2')", { weight: '400' });
                // Note: the exact woff2 URL is not easily derivable here. We'll
                // still attempt a best-effort approach: try to load 'Itim' via
                // document.fonts.load using the font-family name which triggers
                // the browser to fetch the preloaded stylesheet resource.
                document.fonts.load('1rem Itim').then(() => {
                    // nothing needed, document.fonts.ready is used elsewhere
                }).catch(() => {
                    // ignore
                });
            }
        } catch (e) {
            // ignore any errors and rely on stylesheet preload
        }
    })();

    // Ensure Font Awesome stylesheet is present (in case CDN preload didn't apply)
    (function ensureFontAwesome() {
        const faHref = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css';
        const exists = Array.from(document.styleSheets).some(s => s.href && s.href.indexOf('font-awesome') !== -1 || (s.href && s.href.indexOf('fontawesome') !== -1) || (s.href && s.href.indexOf('cdnjs.cloudflare.com') !== -1 && s.href.indexOf('font-awesome') !== -1));
        if (!exists) {
            const link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = faHref;
            document.head.appendChild(link);
        }
    })();
    
    // Loading messages
    const loadingMessages = [
        'กำลังโหลดข้อมูลการจอง',
        'กำลังดึงข้อมูลกิจกรรมและอาหาร',
        'กำลังประมวลผลข้อมูลการจอง',
        'กำลังเตรียมฟอร์มแก้ไขสำหรับท่าน',
        'เกือบเสร็จแล้ว...'
    ];
    
    let messageIndex = 0;
    
    // Change loading message every 400ms (faster, so messages rotate but won't block quick loads)
    const messageInterval = setInterval(() => {
        if (messageIndex < loadingMessages.length - 1) {
            messageIndex++;
            loaderText.textContent = loadingMessages[messageIndex];
        }
    }, 400);
    
    // Function to hide loader and show content
    function hideLoader() {
        clearInterval(messageInterval);
        setTimeout(() => {
            // add transition class to loader for fade-out (CSS handles .hidden)
            loader.classList.add('hidden');

            // Remove the inline styles that were used to forcibly hide the content
            // so that class-based styles can take effect. This ensures the
            // booking form becomes visible even though we used inline hiding.
            try {
                bookingContent.removeAttribute('style');
            } catch (e) {
                // ignore if already removed
            }

            // Add loaded class to trigger transitions in CSS
            bookingContent.classList.add('loaded');

            // If server provided a success or error flash, show it as a SweetAlert
            // after the loader animation completes so the user sees confirmation.
            if (SERVER_SUCCESS || SERVER_ERROR) {
                setTimeout(() => {
                    if (window.Swal) {
                        if (SERVER_SUCCESS) {
                            Swal.fire({
                                icon: 'success',
                                title: 'บันทึกสำเร็จ',
                                text: SERVER_SUCCESS,
                                timer: 3000,
                                showConfirmButton: false
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'เกิดข้อผิดพลาด',
                                text: SERVER_ERROR,
                                timer: 4000,
                                showConfirmButton: false
                            });
                        }
                    } else {
                        // Fallback: reveal inline bootstrap alert if available
                        const alertSelector = SERVER_SUCCESS ? '.alert.alert-success' : '.alert.alert-danger';
                        const alertEl = document.querySelector(alertSelector);
                        if (alertEl) {
                            alertEl.classList.add('show');
                            alertEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    }
                }, 300);
            }

            // Remove loader element from DOM after a short delay to free up z-index
            setTimeout(() => {
                if (loader && loader.parentNode) {
                    loader.parentNode.removeChild(loader);
                }
            }, 600);
        }, 100); // Small delay to show final loading state (shortened for snappy UX)
    }
    
    // Start initialization after a minimum loading time
    let initializationComplete = false;
    let minimumLoadTimeComplete = false;
    
    // Minimum loading time (short — we want to reveal the form quickly once initialization is done)
    setTimeout(() => {
        minimumLoadTimeComplete = true;
        if (initializationComplete) {
            hideLoader();
        }
    }, 250);
    
    // Initialize form functionality
    function initializeForm() {
        try {
            // Your existing initialization code here
            initializeFormElements();
            
            // Mark initialization as complete
            initializationComplete = true;
            
            // Hide loader if minimum time has passed
            if (minimumLoadTimeComplete) {
                hideLoader();
            }
        } catch (error) {
            console.error('Form initialization error:', error);
            // Hide loader quickly on error so user doesn't get stuck
            setTimeout(hideLoader, 100);
        }
    }
    
    // Form elements initialization (your existing code)
    function initializeFormElements() {
    // LINE ID validation (now allows any text)
    const lineIdInput = document.getElementById('line_id');
    if (lineIdInput) {
        lineIdInput.addEventListener('input', function() {
            // Remove existing error first
            const existingError = this.parentNode.querySelector('.validation-error');
            if (existingError) {
                existingError.remove();
            }
            
            // Reset styling
            this.classList.remove('is-invalid');
            
            if (this.value.length > 50) {
                this.value = this.value.substring(0, 50);
                this.classList.add('is-invalid');
                const error = document.createElement('div');
                error.className = 'validation-error text-danger small mt-1';
                error.textContent = 'LINE ID ต้องไม่เกิน 50 ตัวอักษร';
                this.parentNode.appendChild(error);
            }
        });
    }

    // Arrival time validation (now allows any text)
    const arrivalTimeInput = document.getElementById('arrival_time');
    if (arrivalTimeInput) {
        arrivalTimeInput.addEventListener('input', function() {
            // Remove existing error first
            const existingError = this.parentNode.querySelector('.validation-error');
            if (existingError) {
                existingError.remove();
            }
            
            // Reset styling
            this.classList.remove('is-invalid');
            
            if (this.value.length > 10) {
                this.value = this.value.substring(0, 10);
                this.classList.add('is-invalid');
                const error = document.createElement('div');
                error.className = 'validation-error text-danger small mt-1';
                error.textContent = 'เวลาที่มาถึงต้องไม่เกิน 10 ตัวอักษร';
                this.parentNode.appendChild(error);
            }
        });
    }

    // Location dropdowns
    const provinceSelect = document.getElementById('province_id');
    const districtSelect = document.getElementById('district_id');
    const subDistrictSelect = document.getElementById('sub_district_id');

    // Handle province change
    provinceSelect.addEventListener('change', function() {
        const provinceId = this.value;
        districtSelect.innerHTML = '<option value="">เลือกอำเภอ/เขต</option>';
        subDistrictSelect.innerHTML = '<option value="">เลือกตำบล/แขวง</option>';
        
        if (provinceId) {
            fetch(`{{ url('/api/provinces') }}/${provinceId}/districts`)
                .then(response => response.json())
                .then(districts => {
                    districts.forEach(district => {
                        const option = new Option(district.name_th, district.id);
                        districtSelect.add(option);
                    });
                })
                .catch(error => console.error('Error:', error));
        }
    });

    // Handle district change
    districtSelect.addEventListener('change', function() {
        const districtId = this.value;
        subDistrictSelect.innerHTML = '<option value="">เลือกตำบล/แขวง</option>';
        
        if (districtId) {
            fetch(`{{ url('/api/districts') }}/${districtId}/subdistricts`)
                .then(response => response.json())
                .then(subDistricts => {
                    subDistricts.forEach(subDistrict => {
                        const option = new Option(subDistrict.name_th, subDistrict.id);
                        subDistrictSelect.add(option);
                    });
                })
                .catch(error => console.error('Error:', error));
        }
    });

    // Activities handling
    const addActivityBtn = document.getElementById('addActivity');
    const activitySelect = document.getElementById('activity');
    const selectedActivitiesTable = document.getElementById('selectedActivities');
    
    console.log('Activity elements check:', {
        addActivityBtn: addActivityBtn,
        activitySelect: activitySelect,
        selectedActivitiesTable: selectedActivitiesTable
    });
    
    if (!addActivityBtn || !activitySelect || !selectedActivitiesTable) {
        console.error('Activity elements missing!');
        return;
    }
    
    const selectedActivitiesTableBody = selectedActivitiesTable.getElementsByTagName('tbody')[0];
    
        // Function to update activity total price
        function updateActivityTotal(row) {
            const participantsInput = row.querySelector('.activity-participants');
            const participants = parseInt(participantsInput.value) || 0;
            const price = parseFloat(participantsInput.dataset.price) || 0;
            const total = participants * price;
            const totalCell = row.querySelector('.activity-total');
            totalCell.textContent = `${total.toLocaleString('th-TH')} บาท`;
            
            // เพิ่ม highlight effect
            totalCell.classList.add('price-updated');
            setTimeout(() => {
                totalCell.classList.remove('price-updated');
            }, 1000);
            
            updateTotalPrice();
        }        // Function to update total price
        function updateTotalPrice() {
            let total = 0;
            document.querySelectorAll('#selectedActivities tbody tr').forEach(row => {
                const priceText = row.querySelector('.activity-total').textContent;
                if (priceText) {
                    total += parseFloat(priceText.replace(/[^0-9.-]+/g, '')) || 0;
                }
            });
            const totalElement = document.getElementById('totalPrice');
            if (totalElement) {
                totalElement.textContent = `${total.toLocaleString('th-TH')} บาท`;
            }
            
            // อัพเดท sidebar
            const sidebarActivityTotal = document.getElementById('sidebarActivityTotal');
            if (sidebarActivityTotal) {
                sidebarActivityTotal.textContent = `${total.toLocaleString('th-TH')} บาท`;
            }
            if (typeof updateGrandTotal === 'function') {
                updateGrandTotal();
            }
        }    // Add new activity
    addActivityBtn.addEventListener('click', function() {
        console.log('Add activity button clicked');
        const selectedOption = activitySelect.options[activitySelect.selectedIndex];
        if (!selectedOption.value) {
            console.log('No activity selected');
            return;
        }

        const activityId = selectedOption.value;
        console.log('Selected activity ID:', activityId);
        
        if (document.querySelector(`tr[data-activity-id="${activityId}"]`)) {
            alert('กิจกรรมนี้ถูกเลือกแล้ว');
            return;
        }
        
        // Check activity limit (max 10)
        const currentActivities = document.querySelectorAll('#selectedActivities tbody tr').length;
        if (currentActivities >= 10) {
            alert('สามารถเลือกกิจกรรมได้ไม่เกิน 10 กิจกรรม');
            return;
        }

        // Auto-populate with student count or total participants
        const studentCount = parseInt(document.getElementById('student_count').value || 0);
        const teacherCount = parseInt(document.getElementById('teacher_count').value || 0);
        const parentCount = parseInt(document.getElementById('parent_count').value || 0);
        const totalParticipants = studentCount + teacherCount + parentCount;
        
        // Use student count as primary, fallback to total participants, minimum 1
        const defaultParticipants = studentCount > 0 ? studentCount : 
                                  (totalParticipants > 0 ? totalParticipants : 1);

        const activityPrice = parseFloat(selectedOption.dataset.price) || 0;
        const totalPrice = defaultParticipants * activityPrice;
        
        console.log('Adding activity with:', {
            price: activityPrice,
            participants: defaultParticipants,
            total: totalPrice
        });

        const row = selectedActivitiesTableBody.insertRow();
        row.dataset.activityId = activityId;
        row.className = 'fade-in';
        row.innerHTML = `
            <td>
                ${selectedOption.text.split(' (')[0]}
                <input type="hidden" name="activities[]" value="${activityId}">
            </td>
            <td>${activityPrice.toLocaleString('th-TH')} บาท</td>
            <td>
                <div class="input-group input-group-sm" style="width: 120px;">
                    <button type="button" class="btn btn-outline-secondary decrease-participants">-</button>
                    <input type="number" class="form-control text-center activity-participants" 
                           name="activity_participants[]" value="${defaultParticipants}" min="1"
                           data-price="${activityPrice}">
                    <button type="button" class="btn btn-outline-secondary increase-participants">+</button>
                </div>
            </td>
            <td class="activity-total">${totalPrice.toLocaleString('th-TH')} บาท</td>
            <td>
                <button type="button" class="btn btn-danger btn-sm remove-activity">
                    <i class="fas fa-times"></i>
                </button>
            </td>
        `;
        
        // Add smooth animation
        setTimeout(() => {
            row.classList.remove('fade-in');
        }, 300);

        updateTotalPrice();
        activitySelect.value = '';
        console.log('Activity added successfully');
    });

    // Handle activity participants changes and removal
    selectedActivitiesTable.addEventListener('click', function(e) {
        const target = e.target;
        const row = target.closest('tr');
        if (!row) return;

        if (target.closest('.decrease-participants')) {
            const input = row.querySelector('.activity-participants');
            const currentValue = parseInt(input.value) || 1;
            if (currentValue > 1) {
                input.value = currentValue - 1;
                updateActivityTotal(row);
            }
        } else if (target.closest('.increase-participants')) {
            const input = row.querySelector('.activity-participants');
            const currentValue = parseInt(input.value) || 0;
            input.value = currentValue + 1;
            updateActivityTotal(row);
        } else if (target.closest('.remove-activity') || target.classList.contains('fa-times')) {
            console.log('Removing activity row');
            row.classList.add('fade-out');
            setTimeout(() => {
                row.remove();
                updateTotalPrice();
            }, 200);
        }
    });

    // Handle direct input changes in activity participants
    selectedActivitiesTable.addEventListener('change', function(e) {
        if (e.target.classList.contains('activity-participants')) {
            const row = e.target.closest('tr');
            const value = parseInt(e.target.value) || 1;
            if (value < 1) {
                e.target.value = 1;
            }
            updateActivityRowTotal(e.target);
        }
    });

    selectedActivitiesTable.addEventListener('input', function(e) {
        if (e.target.classList.contains('activity-participants')) {
            updateActivityRowTotal(e.target);
        }
    });

    // Handle manual input changes for activity participants
    selectedActivitiesTable.addEventListener('input', function(e) {
        if (e.target.classList.contains('activity-participants')) {
            const row = e.target.closest('tr');
            updateActivityTotal(row);
        }
    });

    // Food Management
    const addFoodBtn = document.getElementById('addFood');
    const foodSelect = document.getElementById('food');
    const selectedFoodsTable = document.getElementById('selectedFoods');
    
    console.log('Food elements check:', {
        addFoodBtn: addFoodBtn,
        foodSelect: foodSelect,
        selectedFoodsTable: selectedFoodsTable
    });
    
    if (!addFoodBtn || !foodSelect || !selectedFoodsTable) {
        console.error('Food elements missing!');
        return;
    }
    
    const selectedFoodsTableBody = selectedFoodsTable.getElementsByTagName('tbody')[0];

        // Function to update food total price
        function updateFoodTotal(row) {
            const quantityInput = row.querySelector('.food-quantity');
            const quantity = parseInt(quantityInput.value) || 0;
            const price = parseFloat(quantityInput.dataset.price) || 0;
            const total = quantity * price;
            const totalCell = row.querySelector('.food-total');
            totalCell.textContent = `${total.toLocaleString('th-TH')} บาท`;
            
            // เพิ่ม highlight effect
            totalCell.classList.add('price-updated');
            setTimeout(() => {
                totalCell.classList.remove('price-updated');
            }, 1000);
            
            updateTotalFoodPrice();
        }        // Function to update total food price
        function updateTotalFoodPrice() {
            let total = 0;
            document.querySelectorAll('#selectedFoods tbody tr').forEach(row => {
                const priceText = row.querySelector('.food-total').textContent;
                if (priceText) {
                    total += parseFloat(priceText.replace(/[^0-9.-]+/g, '')) || 0;
                }
            });
            const totalElement = document.getElementById('totalFoodPrice');
            if (totalElement) {
                totalElement.textContent = `${total.toLocaleString('th-TH')} บาท`;
            }
            
            // อัพเดท sidebar
            const sidebarFoodTotal = document.getElementById('sidebarFoodTotal');
            if (sidebarFoodTotal) {
                sidebarFoodTotal.textContent = `${total.toLocaleString('th-TH')} บาท`;
            }
            if (typeof updateGrandTotal === 'function') {
                updateGrandTotal();
            }
        }
        
        // Function removed - no grand total display in edit mode    // Add new food
    addFoodBtn.addEventListener('click', function() {
        console.log('Add food button clicked');
        const selectedOption = foodSelect.options[foodSelect.selectedIndex];
        if (!selectedOption.value) {
            console.log('No food selected');
            return;
        }

        const foodId = selectedOption.value;
        console.log('Selected food ID:', foodId);
        
        if (document.querySelector(`tr[data-food-id="${foodId}"]`)) {
            alert('รายการอาหารนี้ถูกเลือกแล้ว');
            return;
        }
        
        // Check food limit (max 20)
        const currentFoods = document.querySelectorAll('#selectedFoods tbody tr').length;
        if (currentFoods >= 20) {
            alert('สามารถเลือกอาหารได้ไม่เกิน 20 รายการ');
            return;
        }

        // Auto-populate with student count or total participants (same logic as activities)
        const studentCount = parseInt(document.getElementById('student_count').value || 0);
        const teacherCount = parseInt(document.getElementById('teacher_count').value || 0);
        const parentCount = parseInt(document.getElementById('parent_count').value || 0);
        const totalParticipants = studentCount + teacherCount + parentCount;
        
        // Use student count as primary, fallback to total participants, minimum 1
        const defaultQuantity = studentCount > 0 ? studentCount : 
                               (totalParticipants > 0 ? totalParticipants : 1);

        const foodPrice = parseFloat(selectedOption.dataset.price) || 0;
        const foodName = selectedOption.dataset.name || selectedOption.textContent.split(' (')[0];
        let foodImage = selectedOption.dataset.image;
        const totalPrice = defaultQuantity * foodPrice;
        
        // ถ้าไม่มีรูป ให้ใช้รูป default
        if (!foodImage || foodImage === 'undefined' || foodImage.includes('no-image.png')) {
            foodImage = (window.location.protocol === 'https:' ? 'https://' : 'http://') + 
                       window.location.host + '/images/no-image.png';
        }
        
        console.log('Adding food with:', {
            price: foodPrice,
            name: foodName,
            image: foodImage,
            quantity: defaultQuantity,
            total: totalPrice
        });

        const row = selectedFoodsTableBody.insertRow();
        row.dataset.foodId = foodId;
        row.className = 'fade-in';
        row.innerHTML = `
            <td>
                <img src="${foodImage}" 
                     alt="${foodName}"
                     class="img-thumbnail"
                     style="max-width: 60px; height: 60px; object-fit: cover;"
                     onerror="this.src='${(window.location.protocol === 'https:' ? 'https://' : 'http://') + window.location.host}/images/no-image.png'">
            </td>
            <td>
                ${foodName}
                <input type="hidden" name="foods[]" value="${foodId}">
            </td>
            <td>${foodPrice.toLocaleString('th-TH')} บาท</td>
            <td>
                <div class="input-group input-group-sm">
                    <button type="button" class="btn btn-outline-secondary decrease-quantity">-</button>
                    <input type="number" class="form-control text-center food-quantity" 
                           name="food_quantities[]" value="${defaultQuantity}" min="1" max="500" style="width: 60px"
                           data-price="${foodPrice}">
                    <button type="button" class="btn btn-outline-secondary increase-quantity">+</button>
                </div>
            </td>
            <td class="food-total">${totalPrice.toLocaleString('th-TH')} บาท</td>
            <td>
                <button type="button" class="btn btn-danger btn-sm remove-food">
                    <i class="fas fa-times"></i>
                </button>
            </td>
        `;
        
        // Add smooth animation
        setTimeout(() => {
            row.classList.remove('fade-in');
        }, 300);

        updateTotalFoodPrice();
        foodSelect.value = '';
        console.log('Food added successfully');
    });

    // Handle food quantity changes and removal
    selectedFoodsTable.addEventListener('click', function(e) {
        const target = e.target;
        const row = target.closest('tr');
        if (!row) return;

        if (target.closest('.decrease-quantity')) {
            const input = row.querySelector('.food-quantity');
            const currentValue = parseInt(input.value) || 1;
            if (currentValue > 1) {
                input.value = currentValue - 1;
                updateFoodTotal(row);
            }
        } else if (target.closest('.increase-quantity')) {
            const input = row.querySelector('.food-quantity');
            const currentValue = parseInt(input.value) || 0;
            if (currentValue < 500) {
                input.value = currentValue + 1;
                updateFoodTotal(row);
            }
        } else if (target.closest('.remove-food') || target.classList.contains('fa-times')) {
            console.log('Removing food row');
            row.classList.add('fade-out');
            setTimeout(() => {
                row.remove();
                updateTotalFoodPrice();
            }, 200);
        }
    });

    // Handle direct input changes in food quantities
    selectedFoodsTable.addEventListener('change', function(e) {
        if (e.target.classList.contains('food-quantity')) {
            const row = e.target.closest('tr');
            let value = parseInt(e.target.value) || 1;
            if (value < 1) {
                value = 1;
                e.target.value = 1;
            } else if (value > 500) {
                value = 500;
                e.target.value = 500;
            }
            updateFoodRowTotal(e.target);
        }
    });

    selectedFoodsTable.addEventListener('input', function(e) {
        if (e.target.classList.contains('food-quantity')) {
            updateFoodRowTotal(e.target);
        }
    });

    // Handle manual input changes for food quantities
    selectedFoodsTable.addEventListener('input', function(e) {
        if (e.target.classList.contains('food-quantity')) {
            const row = e.target.closest('tr');
            updateFoodTotal(row);
        }
    });

    // Function to update all activity and food participants based on student count
    function updateAllParticipants() {
        const studentCount = parseInt(document.getElementById('student_count')?.value) || 0;
        const teacherCount = parseInt(document.getElementById('teacher_count')?.value) || 0;
        const parentCount = parseInt(document.getElementById('parent_count')?.value) || 0;
        const totalParticipants = studentCount + teacherCount + parentCount;
        
        if (totalParticipants > 0) {
            // Update activity participants
            document.querySelectorAll('.activity-participants').forEach(input => {
                const newParticipants = studentCount > 0 ? studentCount : totalParticipants;
                if (input.value != newParticipants) {
                    input.value = newParticipants;
                    updateActivityTotal(input.closest('tr'));
                }
            });
            
            // Update food quantities
            document.querySelectorAll('.food-quantity').forEach(input => {
                const newQuantity = studentCount > 0 ? studentCount : totalParticipants;
                if (input.value != newQuantity) {
                    input.value = newQuantity;
                    updateFoodTotal(input.closest('tr'));
                }
            });
        }
    }

    // Add event listeners to update participants automatically
    const participantInputs = ['student_count', 'teacher_count', 'parent_count'];
    participantInputs.forEach(inputId => {
        const input = document.getElementById(inputId);
        if (input) {
            input.addEventListener('input', updateAllParticipants);
            input.addEventListener('change', updateAllParticipants);
        }
    });

    // Helper functions for updating row totals
    function updateActivityRowTotal(input) {
        const row = input.closest('tr');
        const participants = parseInt(input.value) || 1;
        const price = parseFloat(input.dataset.price) || 0;
        const total = participants * price;
        
    row.querySelector('.activity-total').textContent = `${total.toLocaleString('th-TH')} บาท`;
        updateTotalPrice();
    }

    function updateFoodRowTotal(input) {
        const row = input.closest('tr');
        const quantity = parseInt(input.value) || 1;
        const price = parseFloat(input.dataset.price) || 0;
        const total = quantity * price;
        
    row.querySelector('.food-total').textContent = `${total.toLocaleString('th-TH')} บาท`;
        updateTotalFoodPrice();
    }

        // Calculate initial total prices
        updateTotalPrice();
        updateTotalFoodPrice();
        
        // เพิ่มการตรวจสอบการเปลี่ยนแปลงของฟอร์ม
        window.formChanged = false;
        const form = document.getElementById('bookingForm');
        const formElements = form.querySelectorAll('input, select, textarea');
        
        // เก็บค่าเริ่มต้น
        const initialValues = {};
        formElements.forEach(element => {
            initialValues[element.name] = element.value;
        });
        
        // ตรวจสอบการเปลี่ยนแปลง
        formElements.forEach(element => {
            element.addEventListener('change', function() {
                if (this.value !== initialValues[this.name]) {
                    window.formChanged = true;
                }
            });
        });
        
        // ตรวจสอบเมื่อเพิ่ม/ลบ กิจกรรมหรืออาหาร
        document.addEventListener('click', function(e) {
            if (e.target.closest('#addActivity') || e.target.closest('#addFood') || 
                e.target.closest('.remove-activity') || e.target.closest('.remove-food')) {
                window.formChanged = true;
            }
        });
        
        // แจ้งเตือนก่อนออกจากหน้า
        window.addEventListener('beforeunload', function(e) {
            if (window.formChanged) {
                e.preventDefault();
                e.returnValue = '';
                return '';
            }
        });    // จัดการ dropdown จังหวัด-อำเภอ-ตำบล (ใช้ตัวแปรที่ประกาศไว้แล้ว)
    if (provinceSelect && districtSelect && subDistrictSelect) {
        provinceSelect.addEventListener('change', function() {
            const provinceId = this.value;
            
            // ล้างข้อมูลอำเภอและตำบล
            districtSelect.innerHTML = '<option value="">เลือกอำเภอ/เขต</option>';
            subDistrictSelect.innerHTML = '<option value="">เลือกตำบล/แขวง</option>';
            
            if (provinceId) {
                fetch(`{{ url('/bookings/api/districts') }}?province_id=${provinceId}`)
                    .then(response => response.json())
                    .then(districts => {
                        districts.forEach(district => {
                            const option = new Option(district.name_th, district.id);
                            districtSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Error fetching districts:', error);
                    });
            }
        });

        districtSelect.addEventListener('change', function() {
            const districtId = this.value;
            
            // ล้างข้อมูลตำบล
            subDistrictSelect.innerHTML = '<option value="">เลือกตำบล/แขวง</option>';
            
            if (districtId) {
                fetch(`{{ url('/bookings/api/subdistricts') }}?district_id=${districtId}`)
                    .then(response => response.json())
                    .then(subDistricts => {
                        subDistricts.forEach(subDistrict => {
                            const option = new Option(subDistrict.name_th, subDistrict.id);
                            subDistrictSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Error fetching sub-districts:', error);
                    });
            }
        });
    }

        // เพิ่ม tooltip สำหรับข้อมูลช่วยเหลือ
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    } // End of initializeFormElements function
    
    // Start the initialization process immediately for snappier loading
    initializeForm();
});
</script>

<script>
// Form submission with SweetAlert confirmation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('bookingForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            Swal.fire({
                title: 'ยืนยันการแก้ไข?',
                text: "คุณต้องการบันทึกการเปลี่ยนแปลงนี้หรือไม่?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'ใช่, บันทึก',
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                if (result.isConfirmed) {
                    // รีเซ็ต flag เพื่อไม่ให้แจ้งเตือนเมื่อส่งฟอร์ม
                    window.formChanged = false;
                    
                    // แสดง loading state
                    const submitBtn = form.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> กำลังบันทึก...';
                    submitBtn.disabled = true;
                    
                    // ส่งฟอร์มจริง
                    form.removeEventListener('submit', arguments.callee);
                    form.submit();
                }
            });
        });
    }
});
</script>

@endpush
