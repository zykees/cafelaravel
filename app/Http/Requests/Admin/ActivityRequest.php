<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'nullable|string|max:100',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'max_participants' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'primary_image' => 'nullable|integer|exists:activity_images,id',
            'primary_image_new' => 'nullable|integer'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'กรุณาระบุชื่อกิจกรรม',
            'name.max' => 'ชื่อกิจกรรมต้องไม่เกิน 255 ตัวอักษร',
            'description.required' => 'กรุณาระบุรายละเอียดกิจกรรม',
            'duration.max' => 'ระยะเวลากิจกรรมต้องไม่เกิน 100 ตัวอักษร',
            'image.image' => 'ไฟล์ต้องเป็นรูปภาพเท่านั้น',
            'image.mimes' => 'รูปภาพต้องเป็นไฟล์ประเภท jpeg, png, jpg เท่านั้น',
            'image.max' => 'ขนาดรูปภาพต้องไม่เกิน 2MB',
            'max_participants.required' => 'กรุณาระบุจำนวนผู้เข้าร่วมสูงสุดต่อรอบ',
            'max_participants.integer' => 'จำนวนผู้เข้าร่วมต้องเป็นตัวเลขจำนวนเต็ม',
            'max_participants.min' => 'จำนวนผู้เข้าร่วมต้องมากกว่า 0',
            'price.required' => 'กรุณาระบุราคา',
            'price.numeric' => 'ราคาต้องเป็นตัวเลข',
            'price.min' => 'ราคาต้องไม่ต่ำกว่า 0'
        ];
    }
}