<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCycleRequest extends FormRequest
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
        $cycleId = $this->input('id');

        return [
            'id' => ['nullable', 'exists:cycles,id'],
            'libelle' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cycles', 'libelle')->ignore($cycleId),
            ],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after_or_equal:date_debut'],
            'is_active' => ['boolean'],
            'user_id' => ['required', 'exists:users,id'],
        ];
    }
}