<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStructureRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // We will handle authorization via middleware/policies, so we can return true here.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'telephone1' => 'nullable|string|max:30',
            'telephone2' => 'nullable|string|max:30',
            'siteweb' => 'nullable|url|max:255',
            'adresse' => 'nullable|string',
            'devise' => 'nullable|string|max:10',
        ];
    }
}