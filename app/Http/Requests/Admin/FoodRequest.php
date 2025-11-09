<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class FoodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'ingredients' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'is_active' => 'boolean',
            'is_recommended' => 'boolean'
        ];

        // สำหรับการสร้างใหม่
        if ($this->isMethod('post')) {
            $rules['images'] = 'required|array|min:1';
            $rules['images.*'] = 'required|image|mimes:jpeg,png,jpg,gif|max:2048';
            $rules['main_image'] = 'required|integer|min:0';
        } 
        // สำหรับการแก้ไข
        else if ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules['images'] = 'nullable|array';
            $rules['images.*'] = 'required|image|mimes:jpeg,png,jpg,gif|max:2048';
            $rules['primary_image_existing'] = 'nullable|integer|exists:food_images,id';
            $rules['primary_image_new'] = 'nullable|integer|min:0';
            $rules['remove_images'] = 'nullable|string';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'กรุณาระบุชื่อรายการ',
            'name.max' => 'ชื่อรายการต้องไม่เกิน 255 ตัวอักษร',
            'description.required' => 'กรุณาระบุรายละเอียด',
            'images.required' => 'กรุณาเลือกรูปภาพอย่างน้อย 1 รูป',
            'images.*.image' => 'ไฟล์ต้องเป็นรูปภาพเท่านั้น',
            'images.*.mimes' => 'รูปภาพต้องเป็นไฟล์ประเภท jpeg, png, jpg, gif เท่านั้น',
            'images.*.max' => 'ขนาดรูปภาพต้องไม่เกิน 2MB',
            'main_image.required' => 'กรุณาเลือกรูปภาพหลัก',
            'price.required' => 'กรุณาระบุราคา',
            'price.numeric' => 'ราคาต้องเป็นตัวเลขเท่านั้น',
            'price.min' => 'ราคาต้องไม่ต่ำกว่า 0',
            'primary_image_existing.exists' => 'รูปภาพที่เลือกไม่ถูกต้อง'
        ];
    }
}