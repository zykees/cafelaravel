<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => 'required|in:pending,confirmed,cancelled',
            'notes' => 'nullable|string'
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'กรุณาเลือกสถานะการจอง',
            'status.in' => 'สถานะการจองไม่ถูกต้อง'
        ];
    }
}