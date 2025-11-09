<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $uniqueRule = 'unique:categories,name';
        if ($this->route('category')) {
            $uniqueRule .= ',' . $this->route('category')->id;
        }

        return [
            'name' => ['required', 'string', 'max:255', $uniqueRule],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'กรุณาระบุชื่อหมวดหมู่',
            'name.unique' => 'ชื่อหมวดหมู่นี้มีอยู่แล้ว',
            'name.max' => 'ชื่อหมวดหมู่ต้องไม่เกิน 255 ตัวอักษร',
        ];
    }
}
