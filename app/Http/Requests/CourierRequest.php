<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:20',
            'vehicle_plate_number' => 'nullable|string|max:15',
            'level' => 'required|integer|min:1|max:5',
            'is_active' => 'boolean',
        ];
    }
}