<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMembreRequest extends FormRequest
{
    public ?int $membreIdToIgnore = null;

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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $membreId = $this->membreIdToIgnore;

        return [
            'matricule' => ['required', 'string', Rule::unique('membres')->ignore($membreId)],
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'date_naissance' => ['required', 'date'],
            'sexe' => ['required', 'string', Rule::in(['M', 'F'])],
            'beneficiaire' => ['required', 'string'],
            'tuteur' => ['nullable', 'string', 'exists:membres,matricule'],
            'cni' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', Rule::unique('membres')->ignore($membreId)],
            'telephone1' => ['required', 'string', Rule::unique('membres')->ignore($membreId)],
            'telephone2' => ['nullable', 'string'],
            'date_inscription' => ['required', 'date', 'after_or_equal:date_naissance', 'before_or_equal:today'],
            'is_active' => ['boolean'],
            'user_id' => ['required', 'exists:users,id'],
            'type_id' => ['required', 'exists:types,id'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date_naissance.before_or_equal' => 'La date de naissance doit être antérieure ou égale à la date d\'inscription.',
            'date_inscription.before_or_equal' => 'La date d\'inscription ne peut pas être une date future.',
        ];
    }
}
