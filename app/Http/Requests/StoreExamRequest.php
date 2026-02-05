<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->can('manage exams');
    }

    public function rules(): array
    {
        return [
            'institute_id' => 'nullable|exists:institutes,id',
            'specialty_id' => 'nullable|exists:specialties,id',
            'level_id' => 'nullable|exists:levels,id',
            'title' => 'required|string|max:255',
            'date' => 'nullable|date',
            'academic_year' => 'nullable|string|max:20',
            'certificate_type' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ];
    }
}
