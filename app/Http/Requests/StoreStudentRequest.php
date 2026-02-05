<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'national_id' => 'nullable|string|max:50|unique:students,national_id,' . $this->route('student'),
            'email' => 'nullable|email|max:255|unique:students,email,' . $this->route('student'),
            'phone' => 'nullable|string|max:50',
            'institute_id' => 'nullable|integer|exists:institutes,id',
            'level_id' => 'nullable|integer|exists:levels,id',
            'specialty_id' => 'nullable|integer|exists:specialties,id',
        ];
    }
}
