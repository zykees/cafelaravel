<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class NewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'priority' => 'required|integer|min:0',
            'publish_at' => 'required|date',
            'is_active' => 'boolean'
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'กรุณาระบุหัวข้อข่าว',
            'title.max' => 'หัวข้อข่าวต้องไม่เกิน 255 ตัวอักษร',
            'content.required' => 'กรุณาระบุเนื้อหาข่าว',
            'image.image' => 'ไฟล์ต้องเป็นรูปภาพเท่านั้น',
            'image.mimes' => 'รูปภาพต้องเป็นไฟล์ประเภท jpeg, png, jpg เท่านั้น',
            'image.max' => 'ขนาดรูปภาพต้องไม่เกิน 2MB',
            'priority.required' => 'กรุณาระบุลำดับความสำคัญ',
            'priority.integer' => 'ลำดับความสำคัญต้องเป็นตัวเลขจำนวนเต็ม',
            'priority.min' => 'ลำดับความสำคัญต้องไม่ต่ำกว่า 0',
            'publish_at.required' => 'กรุณาระบุวันที่เผยแพร่',
            'publish_at.date' => 'วันที่เผยแพร่ไม่ถูกต้อง'
        ];
    }
}