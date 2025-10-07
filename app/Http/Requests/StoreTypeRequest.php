<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTypeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $typeId = $this->input('id');

        return [
            'id' => ['nullable', 'exists:types,id'],
            'libelle' => [
                'required',
                'string',
                'max:255',
                Rule::unique('types', 'libelle')->ignore($typeId),
            ],
        ];
    }
}