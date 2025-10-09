<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCollecteurRequest extends FormRequest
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
    public function rules($collecteurId = null): array
    {
        $collecteurId = $collecteurId ?? $this->route('id');

        return [
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('collecteurs')->ignore($collecteurId),
            ],
            'telephone1' => [
                'required',
                'string',
                'max:20',
                Rule::unique('collecteurs')->ignore($collecteurId),
            ],
            'telephone2' => ['nullable', 'string', 'max:20'],
            'is_active' => ['required', 'boolean'],
            'user_id' => ['required', 'exists:users,id'],
        ];
    }
}
