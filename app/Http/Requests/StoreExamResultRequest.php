<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExamResultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->can('enter results');
    }

    public function rules(): array
    {
        return [
            'enrollment_id' => 'required|exists:enrollments,id',
            'exam_id' => 'required|exists:exams,id',
            'component_id' => 'nullable|exists:exam_components,id',
            'score' => 'nullable|numeric|min:0',
            'status' => 'required|in:passed,failed,absent,under_review',
            'attempt_date' => 'nullable|date',
        ];
    }
}
