<?php


namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class GalleryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'image_list.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean'
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'กรุณาระบุชื่อรูปภาพ',
            'title.max' => 'ชื่อรูปภาพต้องไม่เกิน 255 ตัวอักษร',
            'cover_image.required' => 'กรุณาเลือกรูปภาพหลัก',
            'cover_image.image' => 'ไฟล์ต้องเป็นรูปภาพเท่านั้น',
            'cover_image.mimes' => 'รูปภาพต้องเป็นไฟล์นามสกุล jpeg, png, หรือ jpg เท่านั้น',
            'cover_image.max' => 'ขนาดรูปภาพต้องไม่เกิน 2MB',
            'image_list.*.image' => 'ไฟล์ต้องเป็นรูปภาพเท่านั้น',
            'image_list.*.mimes' => 'รูปภาพต้องเป็นไฟล์นามสกุล jpeg, png, หรือ jpg เท่านั้น',
            'image_list.*.max' => 'ขนาดรูปภาพต้องไม่เกิน 2MB',
            'category.max' => 'หมวดหมู่ต้องไม่เกิน 50 ตัวอักษร',
            'images.*.image' => 'ไฟล์ต้องเป็นรูปภาพเท่านั้น',
            'images.*.mimes' => 'รูปภาพต้องเป็นไฟล์ประเภท jpeg, png, jpg เท่านั้น',
            'images.*.max' => 'ขนาดรูปภาพต้องไม่เกิน 2MB',
            'sort_order.integer' => 'ลำดับต้องเป็นตัวเลขจำนวนเต็ม',
            'sort_order.min' => 'ลำดับต้องไม่ต่ำกว่า 0'
        ];
    }
}