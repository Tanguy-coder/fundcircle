<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRoleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // In a real app, you'd check for user permissions here.
        // For example: return auth()->user()->can('manage_roles');
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'id' => 'nullable|exists:roles,id',
            'nom' => [
                'required',
                'string',
                'max:255',
                \Illuminate\Validation\Rule::unique('roles', 'nom')->ignore($this->input('id')),
            ],
            'description' => 'nullable|string|max:255',
            'permission_ids' => 'present|array',
            'permission_ids.*' => 'exists:permissions,id',
        ];
    }
}
