<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSpecialtyRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        $id = $this->route('specialty');
        return [
            'name' => 'required|string|max:255|unique:specialties,name,' . $id,
            'code' => 'nullable|string|max:50',
            'institute_id' => 'nullable|integer|exists:institutes,id',
        ];
    }
}
