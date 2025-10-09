<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePermissionRequest extends FormRequest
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
        $permissionId = $this->input('id');

        return [
            'id' => ['nullable', 'exists:permissions,id'],
            'nom' => [
                'required',
                'string',
                'max:255',
                Rule::unique('permissions', 'nom')->ignore($permissionId),
            ],
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('permissions', 'code')->ignore($permissionId),
            ],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }
}