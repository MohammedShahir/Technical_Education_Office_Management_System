<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInstituteRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        $id = $this->route('institute');
        return [
            'name' => 'required|string|max:255|unique:institutes,name,' . $id,
            'type' => 'nullable|string|max:100',
            'code' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'specialties' => 'nullable|array',
            'specialties.*.name' => 'required_with:specialties|string|max:255',
            'specialties.*.code' => 'nullable|string|max:50',
        ];
    }
}
