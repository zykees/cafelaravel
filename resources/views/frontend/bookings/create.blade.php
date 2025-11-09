@extends('frontend.layouts.app')

@section('title', 'จองกิจกรรมทัศนศึกษา')

@section('content')
<div class="booking-form-wrapper">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-sm mb-4">
                <div class="card-header booking-card-header">
                    <h4 class="mb-0">แบบฟอร์มจองกิจกรรมทัศนศึกษา</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm">
                        @csrf
                        @method('POST')
                        
                        <!-- ข้อมูลพื้นฐาน -->
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2">ข้อมูลการจอง</h5>
                            
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label for="school_name" class="form-label">ชื่อโรงเรียนหรือสถานศึกษา <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('school_name') is-invalid @enderror" 
                                           id="school_name" name="school_name" value="{{ old('school_name') }}" 
                                           placeholder="เช่น โรงเรียนบ้านสวน วิทยาลัยเทคนิคกรุงเทพ" maxlength="255" 
                                           oninput="if(this.value.length > 255) this.value = this.value.substring(0, 255);"
                                           onpaste="setTimeout(() => { if(this.value.length > 255) this.value = this.value.substring(0, 255); }, 10);" required>
                                    @error('school_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">ระบุชื่อโรงเรียนหรือสถานศึกษาเต็ม (3-255 ตัวอักษร)</small>
                                </div>

                                <!-- ที่อยู่ -->
                                <div class="col-md-4">
                                    <label for="province_id" class="form-label">จังหวัด <span class="text-danger">*</span></label>
                                    <select class="form-select @error('province_id') is-invalid @enderror" 
                                            id="province_id" name="province_id" required>
                                        <option value="">-- เลือกจังหวัด --</option>
                                        @foreach($provinces as $province)
                                            <option value="{{ $province->id }}" 
                                                {{ old('province_id') == $province->id ? 'selected' : '' }}>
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
                                            id="district_id" name="district_id" required disabled>
                                        <option value="">-- เลือกอำเภอ/เขต --</option>
                                    </select>
                                    @error('district_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">เลือกอำเภอหรือเขต</small>
                                </div>

                                <div class="col-md-4">
                                    <label for="sub_district_id" class="form-label">ตำบล/แขวง <span class="text-danger">*</span></label>
                                    <select class="form-select @error('sub_district_id') is-invalid @enderror" 
                                            id="sub_district_id" name="sub_district_id" required disabled>
                                        <option value="">-- เลือกตำบล/แขวง --</option>
                                    </select>
                                    @error('sub_district_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">เลือกตำบลหรือแขวง</small>
                                </div>

                                <!-- ข้อมูลติดต่อ -->
                                <div class="col-md-12">
                                    <label for="coordinator_name" class="form-label">ชื่อผู้ประสานงาน <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('coordinator_name') is-invalid @enderror" 
                                           id="coordinator_name" name="coordinator_name" value="{{ old('coordinator_name') }}" 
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
                                           id="phone" name="phone" value="{{ old('phone') }}" 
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
                                           id="line_id" name="line_id" value="{{ old('line_id') }}" 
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
                   value="{{ old('booking_date') }}" 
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
                   value="{{ old('arrival_time') }}"
                   placeholder="เช่น 09:30, 13:00, 14:15, เช้า, บ่าย" maxlength="10">
            @error('arrival_time')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="form-text text-muted">ระบุเวลาหรือช่วงเวลาที่คาดว่าจะมาถึง (ไม่เกิน 10 ตัวอักษร) หรือเว้นว่างไว้</small>
        </div>

        <div class="col-md-6">
            <label for="student_count" class="form-label">จำนวนนักเรียน</label>
            <input type="number" 
                   class="form-control @error('student_count') is-invalid @enderror" 
                   id="student_count" 
                   name="student_count" 
                   value="{{ old('student_count') }}" 
                   min="0"
                   max="1000"
                   step="1"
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
                   value="{{ old('grade_level') }}"
                   placeholder="เช่น ป.1-ป.3, ม.4-ม.6, อนุบาล 2 (ไม่บังคับ)" maxlength="20" 
                   oninput="if(this.value.length > 20) this.value = this.value.substring(0, 20);"
                   onpaste="setTimeout(() => { if(this.value.length > 20) this.value = this.value.substring(0, 20); }, 10);">
            @error('grade_level')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="form-text text-muted">ระบุระดับชั้นของนักเรียน (สามารถใช้ตัวย่อได้) หรือเว้นว่างไว้</small>
        </div>

        <div class="col-md-6">
            <label for="teacher_count" class="form-label">จำนวนครูและเจ้าหน้าที่</label>
            <input type="number" 
                   class="form-control @error('teacher_count') is-invalid @enderror" 
                   id="teacher_count" 
                   name="teacher_count" 
                   value="{{ old('teacher_count') }}" 
                   min="0"
                   max="100"
                   step="1"
                   placeholder="เช่น 3, 5, 8 (ไม่บังคับ)"
                   oninput="
                       this.value = this.value.replace(/[^0-9]/g, '');
                       if(parseInt(this.value) > 100) this.value = 100;
                       if(parseInt(this.value) < 0) this.value = '';
                   "
                   onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                   onpaste="setTimeout(() => { 
                       this.value = this.value.replace(/[^0-9]/g, '');
                       if(parseInt(this.value) > 100) this.value = 100;
                   }, 10);">
            @error('teacher_count')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="form-text text-muted">ระบุจำนวนครูและเจ้าหน้าที่ที่ติดตาม (0-100 คน) หรือเว้นว่างไว้</small>
        </div>

        <div class="col-md-6">
            <label for="parent_count" class="form-label">จำนวนผู้ปกครองที่ร่วมเดินทาง</label>
            <input type="number" 
                   class="form-control @error('parent_count') is-invalid @enderror" 
                   id="parent_count" 
                   name="parent_count" 
                   value="{{ old('parent_count') }}" 
                   min="0"
                   max="200"
                   step="1"
                   placeholder="เช่น 0, 10, 25 (ไม่บังคับ)"
                   oninput="
                       this.value = this.value.replace(/[^0-9]/g, '');
                       if(parseInt(this.value) > 200) this.value = 200;
                       if(parseInt(this.value) < 0) this.value = '';
                   "
                   onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                   onpaste="setTimeout(() => { 
                       this.value = this.value.replace(/[^0-9]/g, '');
                       if(parseInt(this.value) > 200) this.value = 200;
                   }, 10);">
            @error('parent_count')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="form-text text-muted">ระบุจำนวนผู้ปกครองที่ติดตามมา (0-200 คน) หรือเว้นว่างไว้หากไม่แน่ใจ</small>
        </div>
    </div>
</div>

                        <!-- กิจกรรมและอาหาร -->
<div class="mb-4">
    <h5 class="border-bottom pb-2">เลือกกิจกรรมและอาหาร</h5>
    
    <div class="row g-3">
        <div class="col-12">
            <label for="activity" class="form-label">เลือกกิจกรรมที่ต้องการเข้าร่วม (ไม่บังคับ)</label>
            <div class="input-group">
                <select class="form-select" id="activity" disabled>
                    <option value="">-- กรุณาระบุจำนวนนักเรียนก่อน --</option>
                    @foreach($activities as $activity)
                        <option value="{{ $activity->id }}" 
                                data-price="{{ $activity->price }}">
                            {{ $activity->name }} ({{ number_format($activity->price) }} บาท/คน)
                        </option>
                    @endforeach
                </select>
                <button type="button" class="btn btn-secondary" id="addActivity" disabled>
                    <i class="fas fa-plus"></i> เพิ่มกิจกรรม
                </button>
            </div>
            <small class="form-text text-muted">กรุณาระบุจำนวนนักเรียนก่อน จึงจะสามารถเลือกกิจกรรมได้ (เลือกได้สูงสุด 10 กิจกรรม, ไม่เลือกก็ได้)</small>
        </div>

        <div class="col-12">
            <div class="table-responsive">
                <table class="table table-bordered" id="selectedActivities">
                    <thead class="table-light">
                        <tr>
                            <th>กิจกรรม</th>
                            <th>ราคา/คน</th>
                            <th>จำนวนผู้เข้าร่วม</th>
                            <th>ราคารวม</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end"><strong>รวม</strong></td>
                            <td id="totalPrice">0 บาท</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="col-12">
            <label for="food" class="form-label">เลือกอาหารและเครื่องดื่ม (ไม่บังคับ)</label>
            <div class="input-group">
                <select class="form-select" id="food" disabled>
                    <option value="">-- กรุณาระบุจำนวนนักเรียนก่อน --</option>
                    @foreach($foods as $food)
                        <option value="{{ $food->id }}" 
                                data-price="{{ $food->price }}"
                                data-name="{{ $food->name }}"
                                data-image="{{ $food->primaryImage ? (str_starts_with($food->primaryImage->image_path, 'http') ? $food->primaryImage->image_path : (request()->secure() ? 'https://' : 'http://') . request()->getHost() . '/storage/' . ltrim($food->primaryImage->image_path, '/')) : (request()->secure() ? 'https://' : 'http://') . request()->getHost() . '/images/no-image.png' }}">
                            {{ $food->name }} ({{ number_format($food->price) }} บาท/กล่อง)
                        </option>
                    @endforeach
                </select>
                <button type="button" class="btn btn-secondary" id="addFood" disabled>
                    <i class="fas fa-plus"></i> เพิ่มอาหาร
                </button>
            </div>
            <small class="form-text text-muted">กรุณาระบุจำนวนนักเรียนก่อน จึงจะสามารถเลือกอาหารและเครื่องดื่มได้ (เลือกได้สูงสุด 20 รายการ, สูงสุด 500 กล่องต่อรายการ)</small>
        </div>

        <div class="col-12">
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
                    <tbody></tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end"><strong>รวม</strong></td>
                            <td id="totalFoodPrice">0 บาท</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

                                <div class="col-12">
                                    <label for="notes" class="form-label">หมายเหตุเพิ่มเติม</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                                              id="notes" name="notes" rows="4" maxlength="500"
                                              placeholder="เช่น นักเรียนแพ้อาหาร, ต้องการความช่วยเหลือพิเศษ, ข้อสังเกตเพิ่มเติม..."
                                              oninput="if(this.value.length > 500) this.value = this.value.substring(0, 500);"
                                              onpaste="setTimeout(() => { if(this.value.length > 500) this.value = this.value.substring(0, 500); }, 10);">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">ระบุข้อมูลเพิ่มเติมที่ต้องการแจ้ง เช่น ข้อมูลแพ้อาหาร หรือความต้องการพิเศษ (ไม่เกิน 500 ตัวอักษร)</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center">
                            <a href="{{ route('home') }}" class="btn btn-secondary btn-lg me-3">
                                <i class="fas fa-home me-2"></i> กลับสู่หน้าหลัก
                            </a>
                            <button type="submit" class="btn btn-secondary btn-lg" id="submitBtn">
                                <i class="fas fa-paper-plane me-2"></i> ส่งการจองทัศนศึกษา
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

@push('styles')
<style>
.booking-form-wrapper {
    position: relative;
    z-index: 1;
    padding-top: 56px; /* ลดระยะห่างจาก navbar เล็กน้อย */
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

.btn-secondary:hover:not(:disabled) {
    background: var(--gradient-primary, linear-gradient(135deg, #A0673A 0%, #D4955A 100%)) !important;
    transform: translateY(-1px);
}

.btn-secondary:disabled {
    background: #6c757d !important;
    border-color: #6c757d !important;
    color: white !important;
    opacity: 0.65;
    cursor: not-allowed;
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

/* Disabled form elements styling */
.form-select:disabled {
    background-color: #e9ecef !important;
    opacity: 0.65;
    cursor: not-allowed;
}

.form-select:disabled option:first-child {
    color: #6c757d;
    font-style: italic;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded - Script started');
    
    // ตรวจสอบ elements หลักๆ
    const testElements = {
        'addActivity': document.getElementById('addActivity'),
        'activity': document.getElementById('activity'),
        'selectedActivities': document.getElementById('selectedActivities'),
        'addFood': document.getElementById('addFood'),
        'food': document.getElementById('food'),
        'selectedFoods': document.getElementById('selectedFoods')
    };
    
    console.log('Element check:', testElements);
    
    // ===== Form Validation Functions =====
    
    // Student count validation (max 1000, not required)
    const studentCountInput = document.getElementById('student_count');
    if (studentCountInput) {
        studentCountInput.addEventListener('input', function() {
            const value = parseInt(this.value);
            
            // Remove existing error first
            const existingError = this.parentNode.querySelector('.validation-error');
            if (existingError) {
                existingError.remove();
            }
            
            // Reset styling
            this.classList.remove('is-invalid');
            
            if (value > 1000) {
                this.classList.add('is-invalid');
                const error = document.createElement('div');
                error.className = 'validation-error text-danger small mt-1';
                error.textContent = 'จำนวนนักเรียนต้องไม่เกิน 1,000 คน';
                this.parentNode.appendChild(error);
                this.value = 1000; // Auto-correct to max value
            } else if (value < 0 && this.value !== '') {
                this.classList.add('is-invalid');
                const error = document.createElement('div');
                error.className = 'validation-error text-danger small mt-1';
                error.textContent = 'จำนวนนักเรียนต้องไม่น้อยกว่า 0';
                this.parentNode.appendChild(error);
                this.value = 0;
            }
            
            // Toggle activity and food selection based on student count
            toggleActivityFoodSelection();
            
            // Auto-populate activity participants when student count changes
            updateAllParticipants();
        });
    }
    
    // Phone number validation (10 digits only)
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            // Only allow numbers
            this.value = this.value.replace(/[^0-9]/g, '');
            
            // Remove existing error first
            const existingError = this.parentNode.querySelector('.validation-error');
            if (existingError) {
                existingError.remove();
            }
            
            // Reset styling
            this.classList.remove('is-invalid');
            
            if (this.value.length > 10) {
                this.value = this.value.substring(0, 10); // Limit to 10 digits
            }
            
            if (this.value.length > 0 && this.value.length !== 10) {
                this.classList.add('is-invalid');
                const error = document.createElement('div');
                error.className = 'validation-error text-danger small mt-1';
                error.textContent = 'เบอร์โทรศัพท์ต้องเป็นตัวเลข 10 หลักเท่านั้น';
                this.parentNode.appendChild(error);
            }
        });
        
        // Prevent non-numeric input
        phoneInput.addEventListener('keypress', function(e) {
            if (e.charCode < 48 || e.charCode > 57) {
                e.preventDefault();
            }
        });
    }
    
    // Coordinator name validation (Thai/English characters only)
    const coordinatorInput = document.getElementById('coordinator_name');
    if (coordinatorInput) {
        coordinatorInput.addEventListener('input', function() {
            // อนุญาตให้ใช้ตัวอักษรไทย อังกฤษ ช่องว่าง และจุด
            const thaiEnglishPattern = /^[a-zA-Zก-๏\s\.]*$/;
            
            // Remove existing error first
            const existingError = this.parentNode.querySelector('.validation-error');
            if (existingError) {
                existingError.remove();
            }
            
            // Reset styling
            this.classList.remove('is-invalid');
            
            // ตรวจสอบเฉพาะเมื่อมีตัวอักษรที่ไม่อนุญาต (ไม่ตรวจสอบว่าเป็น space เปล่า)
            if (this.value && !thaiEnglishPattern.test(this.value)) {
                this.classList.add('is-invalid');
                const error = document.createElement('div');
                error.className = 'validation-error text-danger small mt-1';
                error.textContent = 'ชื่อผู้ประสานงานสามารถใช้ได้เฉพาะตัวอักษรไทย อังกฤษ และช่องว่างเท่านั้น';
                this.parentNode.appendChild(error);
            }
        });
    }
    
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
    
    // Grade level validation (now allows any text)
    const gradeLevelInput = document.getElementById('grade_level');
    if (gradeLevelInput) {
        gradeLevelInput.addEventListener('input', function() {
            // Remove existing error first
            const existingError = this.parentNode.querySelector('.validation-error');
            if (existingError) {
                existingError.remove();
            }
            
            // Reset styling
            this.classList.remove('is-invalid');
            
            if (this.value.length > 20) {
                this.value = this.value.substring(0, 20);
                this.classList.add('is-invalid');
                const error = document.createElement('div');
                error.className = 'validation-error text-danger small mt-1';
                error.textContent = 'ระดับชั้นต้องไม่เกิน 20 ตัวอักษร';
                this.parentNode.appendChild(error);
            }
        });
    }
    
    // Teacher count validation (not required)
    const teacherCountInput = document.getElementById('teacher_count');
    if (teacherCountInput) {
        teacherCountInput.addEventListener('input', function() {
            const value = parseInt(this.value);
            
            // Remove existing error first
            const existingError = this.parentNode.querySelector('.validation-error');
            if (existingError) {
                existingError.remove();
            }
            
            // Reset styling
            this.classList.remove('is-invalid');
            
            if (value > 100) {
                this.classList.add('is-invalid');
                const error = document.createElement('div');
                error.className = 'validation-error text-danger small mt-1';
                error.textContent = 'จำนวนครูต้องไม่เกิน 100 คน';
                this.parentNode.appendChild(error);
                this.value = 100;
            } else if (value < 0) {
                this.value = 0;
            }
            
            // Auto-populate participants when teacher count changes
            updateAllParticipants();
        });
    }
    
    // Parent count validation (not required)
    const parentCountInput = document.getElementById('parent_count');
    if (parentCountInput) {
        parentCountInput.addEventListener('input', function() {
            const value = parseInt(this.value);
            
            // Remove existing error first
            const existingError = this.parentNode.querySelector('.validation-error');
            if (existingError) {
                existingError.remove();
            }
            
            // Reset styling
            this.classList.remove('is-invalid');
            
            if (value > 200) {
                this.classList.add('is-invalid');
                const error = document.createElement('div');
                error.className = 'validation-error text-danger small mt-1';
                error.textContent = 'จำนวนผู้ปกครองต้องไม่เกิน 200 คน';
                this.parentNode.appendChild(error);
                this.value = 200;
            } else if (value < 0) {
                this.value = '';
            }
            
            // Auto-populate participants when parent count changes
            updateAllParticipants();
        });
    }
    
    // Notes validation with character counter
    const notesInput = document.getElementById('notes');
    if (notesInput) {
        // Create character counter
        const counterDiv = document.createElement('div');
        counterDiv.className = 'text-muted small mt-1';
        counterDiv.id = 'notes-counter';
        notesInput.parentNode.appendChild(counterDiv);
        
        function updateCounter() {
            const remaining = 500 - notesInput.value.length;
            counterDiv.textContent = `เหลือ ${remaining} ตัวอักษร`;
            counterDiv.className = remaining < 50 ? 'text-warning small mt-1' : 'text-muted small mt-1';
        }
        
        // Initial counter
        updateCounter();
        
        notesInput.addEventListener('input', function() {
            // Remove existing error first
            const existingError = this.parentNode.querySelector('.validation-error');
            if (existingError) {
                existingError.remove();
            }
            
            // Reset styling
            this.classList.remove('is-invalid');
            
            if (this.value.length > 500) {
                this.value = this.value.substring(0, 500);
                this.classList.add('is-invalid');
                const error = document.createElement('div');
                error.className = 'validation-error text-danger small mt-1';
                error.textContent = 'หมายเหตุต้องไม่เกิน 500 ตัวอักษร';
                this.parentNode.appendChild(error);
            }
            
            updateCounter();
        });
    }
    
    // Function to toggle activity and food selection based on student count
    function toggleActivityFoodSelection() {
        const studentCount = parseInt(studentCountInput?.value) || 0;
        const activitySelect = document.getElementById('activity');
        const addActivityBtn = document.getElementById('addActivity');
        const foodSelect = document.getElementById('food');
        const addFoodBtn = document.getElementById('addFood');
        
        if (studentCount > 0) {
            // Enable activity selection
            if (activitySelect) {
                activitySelect.disabled = false;
                activitySelect.querySelector('option[value=""]').textContent = '-- เลือกกิจกรรม --';
            }
            if (addActivityBtn) {
                addActivityBtn.disabled = false;
            }
            
            // Enable food selection
            if (foodSelect) {
                foodSelect.disabled = false;
                foodSelect.querySelector('option[value=""]').textContent = '-- เลือกอาหาร/เครื่องดื่ม --';
            }
            if (addFoodBtn) {
                addFoodBtn.disabled = false;
            }
            
            // Update helper text
            const activityHelperText = activitySelect?.parentNode.nextElementSibling;
            if (activityHelperText && activityHelperText.classList.contains('form-text')) {
                activityHelperText.textContent = 'เลือกกิจกรรมที่ต้องการ จากนั้นกดปุ่ม "เพิ่มกิจกรรม" (เลือกได้สูงสุด 10 กิจกรรม, ไม่เลือกก็ได้)';
            }
            
            const foodHelperText = foodSelect?.parentNode.nextElementSibling;
            if (foodHelperText && foodHelperText.classList.contains('form-text')) {
                foodHelperText.textContent = 'เลือกอาหารหรือเครื่องดื่มที่ต้องการสั่งเพิ่ม (เลือกได้สูงสุด 20 รายการ, สูงสุด 500 กล่องต่อรายการ)';
            }
        } else {
            // Disable activity selection
            if (activitySelect) {
                activitySelect.disabled = true;
                activitySelect.querySelector('option[value=""]').textContent = '-- กรุณาระบุจำนวนนักเรียนก่อน --';
            }
            if (addActivityBtn) {
                addActivityBtn.disabled = true;
            }
            
            // Disable food selection
            if (foodSelect) {
                foodSelect.disabled = true;
                foodSelect.querySelector('option[value=""]').textContent = '-- กรุณาระบุจำนวนนักเรียนก่อน --';
            }
            if (addFoodBtn) {
                addFoodBtn.disabled = true;
            }
            
            // Update helper text
            const activityHelperText = activitySelect?.parentNode.nextElementSibling;
            if (activityHelperText && activityHelperText.classList.contains('form-text')) {
                activityHelperText.textContent = 'กรุณาระบุจำนวนนักเรียนก่อน จึงจะสามารถเลือกกิจกรรมได้ (เลือกได้สูงสุด 10 กิจกรรม, ไม่เลือกก็ได้)';
            }
            
            const foodHelperText = foodSelect?.parentNode.nextElementSibling;
            if (foodHelperText && foodHelperText.classList.contains('form-text')) {
                foodHelperText.textContent = 'กรุณาระบุจำนวนนักเรียนก่อน จึงจะสามารถเลือกอาหารและเครื่องดื่มได้ (เลือกได้สูงสุด 20 รายการ, สูงสุด 500 กล่องต่อรายการ)';
            }
        }
    }

    // Function to update all activity and food participants based on student count
    function updateAllParticipants() {
        const studentCount = parseInt(studentCountInput?.value) || 0;
        const teacherCount = parseInt(teacherCountInput?.value) || 0;
        const parentCount = parseInt(parentCountInput?.value) || 0;
        const totalParticipants = studentCount + teacherCount + parentCount;
        
        if (totalParticipants > 0) {
            // Update activity participants
            document.querySelectorAll('.activity-participants').forEach(input => {
                // Use student count as default, or total if no students specified
                const defaultValue = studentCount > 0 ? studentCount : totalParticipants;
                if (parseInt(input.value) === 1 || input.value === '') {
                    input.value = defaultValue;
                    updateActivityRowTotal(input);
                }
            });
            
            // Update food quantities
            document.querySelectorAll('.food-quantity').forEach(input => {
                // Use student count as default, or total if no students specified
                const defaultValue = studentCount > 0 ? studentCount : totalParticipants;
                if (parseInt(input.value) === 1 || input.value === '') {
                    input.value = defaultValue;
                    const price = parseFloat(input.dataset.price);
                    const total = defaultValue * price;
                    const row = input.closest('tr');
                    row.querySelector('.food-total').textContent = total.toLocaleString() + ' บาท';
                }
            });
            
            updateTotalFoodPrice();
            updateGrandTotal();
        }
    }

    // ===== Location Dropdowns =====
    // Province-District-SubDistrict Cascade Dropdowns
    const provinceSelect = document.getElementById('province_id');
    const districtSelect = document.getElementById('district_id');
    const subDistrictSelect = document.getElementById('sub_district_id');

    // เมื่อเลือกจังหวัด
    provinceSelect.addEventListener('change', function() {
        const provinceId = this.value;
        districtSelect.innerHTML = '<option value="">เลือกอำเภอ</option>';
        subDistrictSelect.innerHTML = '<option value="">เลือกตำบล</option>';
        
        if (!provinceId) {
            districtSelect.disabled = true;
            subDistrictSelect.disabled = true;
            return;
        }

        // กรองอำเภอตามจังหวัดที่เลือก
        const districts = @json($districts);
        const filteredDistricts = districts.filter(district => district.province_id == provinceId);
        
        filteredDistricts.forEach(district => {
            districtSelect.innerHTML += `
                <option value="${district.id}">${district.name_th}</option>
            `;
        });
        
        districtSelect.disabled = false;
        subDistrictSelect.disabled = true;

        // ถ้ามี old value ให้เลือกอำเภอนั้น
        const oldDistrictId = "{{ old('district_id') }}";
        if (oldDistrictId) {
            districtSelect.value = oldDistrictId;
            districtSelect.dispatchEvent(new Event('change'));
        }
    });

    // เมื่อเลือกอำเภอ
    districtSelect.addEventListener('change', function() {
        const districtId = this.value;
        subDistrictSelect.innerHTML = '<option value="">เลือกตำบล</option>';
        
        if (!districtId) {
            subDistrictSelect.disabled = true;
            return;
        }

        // กรองตำบลตามอำเภอที่เลือก
        const subDistricts = @json($subDistricts);
        const filteredSubDistricts = subDistricts.filter(subDistrict => subDistrict.district_id == districtId);
        
        filteredSubDistricts.forEach(subDistrict => {
            subDistrictSelect.innerHTML += `
                <option value="${subDistrict.id}">${subDistrict.name_th}</option>
            `;
        });
        
        subDistrictSelect.disabled = false;

        // ถ้ามี old value ให้เลือกตำบลนั้น
        const oldSubDistrictId = "{{ old('sub_district_id') }}";
        if (oldSubDistrictId) {
            subDistrictSelect.value = oldSubDistrictId;
        }
    });

    // Grade Levels ไม่ต้องใช้ fetch - ใช้ input text ให้ผู้ใช้กรอกเอง

    // Activities Management
    const addActivityBtn = document.getElementById('addActivity');
    const activitySelect = document.getElementById('activity');
    const selectedActivitiesTable = document.getElementById('selectedActivities');
    
    console.log('Activity elements check:', {
        addActivityBtn: !!addActivityBtn,
        activitySelect: !!activitySelect,
        selectedActivitiesTable: !!selectedActivitiesTable
    });
    
    if (!addActivityBtn) {
        console.error('addActivity button not found!');
    } else if (!activitySelect) {
        console.error('activity select not found!');
    } else if (!selectedActivitiesTable) {
        console.error('selectedActivities table not found!');
    } else {
        const selectedActivitiesTableBody = selectedActivitiesTable.getElementsByTagName('tbody')[0];
        
        if (!selectedActivitiesTableBody) {
            console.error('selectedActivities tbody not found!');
        } else {
            console.log('All activity elements found successfully');
            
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

        const activityPrice = parseFloat(selectedOption.dataset.price);
        const totalPrice = defaultParticipants * activityPrice;

        console.log('Adding activity with:', {
            price: activityPrice,
            participants: defaultParticipants,
            total: totalPrice
        });

        const row = selectedActivitiesTableBody.insertRow();
        row.dataset.activityId = activityId;
        row.innerHTML = `
            <td>${selectedOption.text.split(' (')[0]}
                <input type="hidden" name="activities[]" value="${activityId}">
                <input type="hidden" name="activity_participants[]" value="${defaultParticipants}">
            </td>
            <td>${activityPrice.toLocaleString()} บาท</td>
            <td>
                <div class="input-group input-group-sm">
                    <button type="button" class="btn btn-outline-secondary decrease-participants">
                        <i class="fas fa-minus"></i>
                    </button>
                    <input type="number" class="form-control text-center activity-participants" 
                           value="${defaultParticipants}" min="1" max="1200" style="width: 60px"
                           data-price="${activityPrice}">
                    <button type="button" class="btn btn-outline-secondary increase-participants">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </td>
            <td class="activity-total">${totalPrice.toLocaleString()} บาท</td>
            <td>
                <button type="button" class="btn btn-danger btn-sm remove-activity">
                    <i class="fas fa-times"></i>
                </button>
            </td>
        `;

        updateTotalPrice();
        activitySelect.value = '';
        
        // Initial update of grand total
        updateGrandTotal();
        console.log('Activity added successfully');
    });

    // จัดการการเปลี่ยนแปลงจำนวนคนในแต่ละกิจกรรม
    selectedActivitiesTable.addEventListener('click', function(e) {
        if (e.target.closest('.decrease-participants')) {
            const input = e.target.closest('.input-group').querySelector('.activity-participants');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
                updateActivityRowTotal(input);
            }
        } else if (e.target.closest('.increase-participants')) {
            const input = e.target.closest('.input-group').querySelector('.activity-participants');
            const newValue = parseInt(input.value) + 1;
            if (newValue <= 1200) {
                input.value = newValue;
                updateActivityRowTotal(input);
            } else {
                alert('จำนวนผู้เข้าร่วมกิจกรรมต้องไม่เกิน 1,200 คน');
            }
        } else if (e.target.closest('.remove-activity')) {
            const row = e.target.closest('tr');
            // ลบ hidden input fields ของกิจกรรมนี้
            const activityInputs = row.querySelectorAll('input[name="activities[]"]');
            const participantInputs = row.querySelectorAll('input[name="activity_participants[]"]');
            
            activityInputs.forEach(input => input.remove());
            participantInputs.forEach(input => input.remove());
            
            row.remove();
            updateTotalPrice();
            updateGrandTotal();
        }
    });

    // Handle direct input changes in activity participants
    selectedActivitiesTable.addEventListener('change', function(e) {
        if (e.target.classList.contains('activity-participants')) {
            const value = parseInt(e.target.value);
            if (value < 1) {
                e.target.value = 1;
            } else if (value > 1200) {
                e.target.value = 1200;
                alert('จำนวนผู้เข้าร่วมกิจกรรมต้องไม่เกิน 1,200 คน');
            }
            updateActivityRowTotal(e.target);
        }
    });
        }
    }

    function updateActivityRowTotal(input) {
        const row = input.closest('tr');
        const participants = parseInt(input.value);
        const price = parseFloat(input.dataset.price);
        const total = participants * price;
        
        // Update the hidden input
        const hiddenInput = row.querySelector('input[name="activity_participants[]"]');
        if (hiddenInput) {
            hiddenInput.value = participants;
        }
        
        row.querySelector('.activity-total').textContent = `${total.toLocaleString()} บาท`;
        updateTotalPrice();
        updateGrandTotal();
    }

    function updateFoodRowTotal(input) {
        const row = input.closest('tr');
        const quantity = parseInt(input.value);
        const price = parseFloat(input.dataset.price);
        const total = quantity * price;
        row.querySelector('.food-total').textContent = `${total.toLocaleString()} บาท`;
        updateTotalFoodPrice();
        updateGrandTotal();
    }

    function updateTotalPrice() {
        let total = 0;
        document.querySelectorAll('#selectedActivities tbody tr').forEach(row => {
            const priceText = row.querySelector('.activity-total').textContent;
            total += parseFloat(priceText.replace(/[^0-9.-]+/g, ''));
        });

        document.getElementById('totalPrice').textContent = `${total.toLocaleString()} บาท`;
        updateGrandTotal();
    }

    function updateTotalFoodPrice() {
        let total = 0;
        document.querySelectorAll('#selectedFoods tbody tr').forEach(row => {
            const priceText = row.cells[4].textContent; // เปลี่ยนเป็น index 4 เพราะเพิ่มคอลัมน์รูปภาพ
            total += parseFloat(priceText.replace(/[^0-9.-]+/g, ''));
        });

        document.getElementById('totalFoodPrice').textContent = `${total.toLocaleString()} บาท`;
        updateGrandTotal();
    }
    
    function updateGrandTotal() {
        const activityTotal = parseFloat(document.getElementById('totalPrice').textContent.replace(/[^0-9.-]+/g, '')) || 0;
        const foodTotal = parseFloat(document.getElementById('totalFoodPrice').textContent.replace(/[^0-9.-]+/g, '')) || 0;
        const grandTotal = activityTotal + foodTotal;
        
        document.getElementById('grandTotal').textContent = `${grandTotal.toLocaleString()} บาท`;
        
        // Update submit button state
        const submitBtn = document.getElementById('submitBtn');
        if (activityTotal === 0) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i> ส่งการจองทัศนศึกษา (ไม่มีกิจกรรม)';
            submitBtn.className = 'btn btn-success btn-lg';
        } else {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i> ส่งการจองทัศนศึกษา';
            submitBtn.className = 'btn btn-primary btn-lg';
        }
    }

    // Food Management
    const addFoodBtn = document.getElementById('addFood');
    const foodSelect = document.getElementById('food');
    const selectedFoodsTable = document.getElementById('selectedFoods');

    console.log('Food elements check:', {
        addFoodBtn: !!addFoodBtn,
        foodSelect: !!foodSelect,
        selectedFoodsTable: !!selectedFoodsTable
    });
    
    if (!addFoodBtn) {
        console.error('addFood button not found!');
    } else if (!foodSelect) {
        console.error('food select not found!');
    } else if (!selectedFoodsTable) {
        console.error('selectedFoods table not found!');
    } else {
        const selectedFoodsTableBody = selectedFoodsTable.getElementsByTagName('tbody')[0];
        
        if (!selectedFoodsTableBody) {
            console.error('selectedFoods tbody not found!');
        } else {
            console.log('All food elements found successfully');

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
            alert('อาหารนี้ถูกเลือกแล้ว');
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

        const foodPrice = parseFloat(selectedOption.dataset.price);
        const foodName = selectedOption.dataset.name;
        const foodImage = selectedOption.dataset.image;
        const totalPrice = defaultQuantity * foodPrice;

        console.log('Adding food with:', {
            name: foodName,
            price: foodPrice,
            image: foodImage,
            quantity: defaultQuantity,
            total: totalPrice
        });

        const row = selectedFoodsTableBody.insertRow();
        row.dataset.foodId = foodId;
        row.innerHTML = `
            <td>
                <img src="${foodImage}" 
                     alt="${foodName}"
                     class="img-thumbnail"
                     style="max-width: 60px;">
            </td>
            <td>
                ${foodName}
                <input type="hidden" name="foods[]" value="${foodId}">
            </td>
            <td>${foodPrice.toLocaleString()} บาท</td>
            <td>
                <div class="input-group input-group-sm">
                    <button type="button" class="btn btn-outline-secondary decrease-quantity">
                        <i class="fas fa-minus"></i>
                    </button>
                    <input type="number" class="form-control text-center food-quantity" 
                           name="food_quantities[]" value="${defaultQuantity}" min="1" max="500" style="width: 60px"
                           data-price="${foodPrice}">
                    <button type="button" class="btn btn-outline-secondary increase-quantity">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </td>
            <td class="food-total">${totalPrice.toLocaleString()} บาท</td>
            <td>
                <button type="button" class="btn btn-danger btn-sm remove-food">
                    <i class="fas fa-times"></i>
                </button>
            </td>
        `;

        updateTotalFoodPrice();
        foodSelect.value = '';
        
        // Update grand total
        updateGrandTotal();
        console.log('Food added successfully');
    });

    // จัดการการเปลี่ยนแปลงจำนวนกล่องในแต่ละรายการอาหาร
    selectedFoodsTable.addEventListener('click', function(e) {
        if (e.target.closest('.decrease-quantity')) {
            const input = e.target.closest('.input-group').querySelector('.food-quantity');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
                updateFoodRowTotal(input);
            }
        } else if (e.target.closest('.increase-quantity')) {
            const input = e.target.closest('.input-group').querySelector('.food-quantity');
            const newValue = parseInt(input.value) + 1;
            if (newValue <= 500) {
                input.value = newValue;
                updateFoodRowTotal(input);
            } else {
                alert('จำนวนอาหารต้องไม่เกิน 500 กล่องต่อรายการ');
            }
        } else if (e.target.closest('.remove-food')) {
            const row = e.target.closest('tr');
            // ลบ hidden input fields ของอาหารนี้
            const foodInputs = row.querySelectorAll('input[name="foods[]"]');
            const quantityInputs = row.querySelectorAll('input[name="food_quantities[]"]');
            
            foodInputs.forEach(input => input.remove());
            quantityInputs.forEach(input => input.remove());
            
            row.remove();
            updateTotalFoodPrice();
            updateGrandTotal();
        }
    });

    selectedFoodsTable.addEventListener('change', function(e) {
        if (e.target.classList.contains('food-quantity')) {
            const value = parseInt(e.target.value);
            if (value < 1) {
                e.target.value = 1;
            } else if (value > 500) {
                e.target.value = 500;
                alert('จำนวนอาหารต้องไม่เกิน 500 กล่องต่อรายการ');
            }
            updateFoodRowTotal(e.target);
        }
    });
        }
    }
    
    // Initialize the form state
    toggleActivityFoodSelection(); // Check initial state
    updateGrandTotal();
    
    // ===== Form Submission Validation =====
    const bookingForm = document.getElementById('bookingForm');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function(e) {
            let hasErrors = false;
            const errors = [];
            
            // Check student count only if provided
            const studentCount = parseInt(studentCountInput?.value || 0);
            if (studentCount > 1000) {
                hasErrors = true;
                errors.push('จำนวนนักเรียนต้องไม่เกิน 1,000 คน');
            }
            
            // Check phone number
            const phoneValue = phoneInput?.value || '';
            if (phoneValue && phoneValue.length !== 10) {
                hasErrors = true;
                errors.push('เบอร์โทรศัพท์ต้องเป็นตัวเลข 10 หลักเท่านั้น');
            }
            
            // Check for any validation errors on page
            const validationErrors = document.querySelectorAll('.validation-error');
            if (validationErrors.length > 0) {
                hasErrors = true;
                errors.push('กรุณาแก้ไขข้อมูลที่ผิดพลาดก่อนส่งฟอร์ม');
            }
            
            if (hasErrors) {
                e.preventDefault();
                alert('พบข้อผิดพลาด:\n• ' + errors.join('\n• '));
                return false;
            }
        });
    }
});
</script>
@endpush
