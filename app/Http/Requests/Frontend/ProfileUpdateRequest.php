<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'avatar' => ['nullable', 'image', 'max:2048'], // ขนาดไม่เกิน 2MB
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'กรุณาระบุชื่อ',
            'avatar.image' => 'ไฟล์ต้องเป็นรูปภาพเท่านั้น',
            'avatar.max' => 'ขนาดไฟล์ต้องไม่เกิน 2MB',
        ];
    }
}
