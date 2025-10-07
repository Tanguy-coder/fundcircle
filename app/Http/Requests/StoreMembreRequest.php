<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMembreRequest extends FormRequest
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
        $membreId = $this->input('id');

        return [
            'id' => ['nullable', 'exists:membres,id'],
            'matriccule' => [
                'required',
                'string',
                'max:255',
                Rule::unique('membres', 'matriccule')->ignore($membreId),
            ],
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'date_naissance' => ['required', 'date'],
            'sexe' => ['required', 'string', 'max:255'],
            'beneficiaire' => ['required', 'string', 'max:255'],
            'tuteur' => ['nullable', 'exists:membres,id'],
            'cni' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('membres', 'email')->ignore($membreId),
            ],
            'telephone1' => [
                'required',
                'string',
                'max:255',
                Rule::unique('membres', 'telephone1')->ignore($membreId),
            ],
            'telephone2' => ['nullable', 'string', 'max:255'],
            'date_inscription' => ['required', 'date'],
            'is_active' => ['boolean'],
            'user_id' => ['required', 'exists:users,id'],
            'type_id' => ['required', 'exists:types,id'],
        ];
    }
}