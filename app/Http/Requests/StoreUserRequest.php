<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public ?int $userIdToIgnore = null; // Public property to set from Livewire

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
        $userId = $this->userIdToIgnore; // Use the set property

        return [
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users')->ignore($userId),
            ],
            'email' => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($userId),
            ],
            'telephone1' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users')->ignore($userId),
            ],
            'telephone2' => ['nullable', 'string', 'max:255'],
            'adresse' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
            'membres_id' => ['nullable', 'string', 'max:255'],
            'password' => [
                Rule::requiredIf(!$userId),
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
            'selectedRoles' => ['present', 'array'],
            'selectedRoles.*' => ['exists:roles,id'],
        ];
    }
}
