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
    public function rules(): array
    {
        $collecteurId = $this->input('id');

        return [
            'id' => ['nullable', 'exists:collecteurs,id'],
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('collecteurs', 'email')->ignore($collecteurId),
            ],
            'telephone1' => [
                'required',
                'string',
                'max:255',
                Rule::unique('collecteurs', 'telephone1')->ignore($collecteurId),
            ],
            'telephone2' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
            'user_id' => ['required', 'exists:users,id'],
        ];
    }
}