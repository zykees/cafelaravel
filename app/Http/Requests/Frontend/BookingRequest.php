<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Activity;

class BookingRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
{
    $minDate = now()->addDays(1)->format('Y-m-d');
    $maxDate = now()->addMonths(3)->format('Y-m-d');

    return [
        'school_name' => 'required|string|max:255|min:3',
        'province_id' => 'required|exists:provinces,id',
        'district_id' => 'required|exists:districts,id', 
        'sub_district_id' => 'required|exists:sub_districts,id',
        'coordinator_name' => 'required|string|max:255',
        'phone' => 'required|string|regex:/^[0-9]{10}$/|size:10',
        'line_id' => 'nullable|string|max:50',
        'booking_date' => "required|date|after_or_equal:$minDate|before_or_equal:$maxDate",
        'arrival_time' => 'nullable|string|max:10',
        'student_count' => 'nullable|integer|min:0|max:1000',
        'grade_level' => 'nullable|string|max:20',
        'teacher_count' => 'nullable|integer|min:0|max:100',
        'parent_count' => 'nullable|integer|min:0|max:200',
        'notes' => 'nullable|string|max:500',
        'activities' => 'nullable|array|max:10',
        'activities.*' => 'exists:activities,id',
        'activity_participants' => 'sometimes|array',
        'activity_participants.*' => 'sometimes|integer|min:1|max:1200',
        'foods' => 'nullable|array|max:20',
        'foods.*' => 'exists:foods,id',
        'food_quantities' => 'nullable|array',
        'food_quantities.*' => 'integer|min:1|max:500'
    ];
}

    public function messages()
    {
        return [
            // School name validation
            'school_name.required' => 'กรุณากรอกชื่อโรงเรียน',
            'school_name.min' => 'ชื่อโรงเรียนต้องมีอย่างน้อย 3 ตัวอักษร',
            'school_name.max' => 'ชื่อโรงเรียนต้องไม่เกิน 255 ตัวอักษร',
            
            // Location validation
            'province_id.required' => 'กรุณาเลือกจังหวัด',
            'province_id.exists' => 'จังหวัดที่เลือกไม่ถูกต้อง',
            'district_id.required' => 'กรุณาเลือกอำเภอ/เขต',
            'district_id.exists' => 'อำเภอ/เขตที่เลือกไม่ถูกต้อง',
            'sub_district_id.required' => 'กรุณาเลือกตำบล/แขวง',
            'sub_district_id.exists' => 'ตำบล/แขวงที่เลือกไม่ถูกต้อง',
            
            // Coordinator validation
            'coordinator_name.required' => 'กรุณากรอกชื่อผู้ประสานงาน',
            'coordinator_name.max' => 'ชื่อผู้ประสานงานต้องไม่เกิน 255 ตัวอักษร',
            
            // Phone validation
            'phone.required' => 'กรุณากรอกเบอร์โทรศัพท์',
            'phone.regex' => 'เบอร์โทรศัพท์ต้องเป็นตัวเลข 10 หลักเท่านั้น',
            'phone.size' => 'เบอร์โทรศัพท์ต้องเป็น 10 หลักเท่านั้น',
            
            // Line ID validation
            'line_id.max' => 'LINE ID ต้องไม่เกิน 50 ตัวอักษร',
            
            // Date and time validation
            'booking_date.required' => 'กรุณาเลือกวันที่เข้าร่วมกิจกรรม',
            'booking_date.date' => 'รูปแบบวันที่ไม่ถูกต้อง',
            'booking_date.after_or_equal' => 'วันที่เข้าร่วมกิจกรรมต้องไม่น้อยกว่าวันพรุ่งนี้',
            'booking_date.before_or_equal' => 'วันที่เข้าร่วมกิจกรรมต้องไม่เกิน 3 เดือนจากวันนี้',
            'arrival_time.max' => 'เวลาที่มาถึงต้องไม่เกิน 10 ตัวอักษร',
            
            // Participant count validation (now optional)
            'student_count.integer' => 'จำนวนนักเรียนต้องเป็นตัวเลขจำนวนเต็ม',
            'student_count.min' => 'จำนวนนักเรียนต้องตั้งแต่ 0 คนขึ้นไป',
            'student_count.max' => 'จำนวนนักเรียนต้องไม่เกิน 1,000 คน',
            
            'teacher_count.integer' => 'จำนวนครูต้องเป็นตัวเลขจำนวนเต็ม',
            'teacher_count.min' => 'จำนวนครูต้องตั้งแต่ 0 คนขึ้นไป',
            'teacher_count.max' => 'จำนวนครูต้องไม่เกิน 100 คน',
            
            'parent_count.integer' => 'จำนวนผู้ปกครองต้องเป็นตัวเลขจำนวนเต็ม',
            'parent_count.min' => 'จำนวนผู้ปกครองต้องตั้งแต่ 0 คนขึ้นไป',
            'parent_count.max' => 'จำนวนผู้ปกครองต้องไม่เกิน 200 คน',
            
            // Grade level validation (now optional)
            'grade_level.max' => 'ระดับชั้นต้องไม่เกิน 20 ตัวอักษร',
            
            // Notes validation
            'notes.max' => 'หมายเหตุต้องไม่เกิน 500 ตัวอักษร',
            
            // Activities validation
            'activities.array' => 'รูปแบบข้อมูลกิจกรรมไม่ถูกต้อง',
            'activities.max' => 'สามารถเลือกกิจกรรมได้ไม่เกิน 10 กิจกรรม',
            'activities.*.exists' => 'กิจกรรมที่เลือกไม่ถูกต้อง',
            
            'activity_participants.*.min' => 'จำนวนผู้เข้าร่วมกิจกรรมต้องอย่างน้อย 1 คน',
            'activity_participants.*.max' => 'จำนวนผู้เข้าร่วมกิจกรรมต้องไม่เกิน 1,200 คน',
            
            // Food validation
            'foods.max' => 'สามารถเลือกอาหารได้ไม่เกิน 20 รายการ',
            'foods.*.exists' => 'รายการอาหารที่เลือกไม่ถูกต้อง',
            'food_quantities.*.min' => 'จำนวนอาหารต้องอย่างน้อย 1 กล่อง',
            'food_quantities.*.max' => 'จำนวนอาหารต้องไม่เกิน 500 กล่อง'
        ];
    }
}
