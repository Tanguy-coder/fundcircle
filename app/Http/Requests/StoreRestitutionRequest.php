<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRestitutionRequest extends FormRequest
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
        $restitutionId = $this->input('id');

        return [
            'id' => ['nullable', 'exists:restitutions,id'],
            'adhesion_id' => ['required', 'exists:adhesions,id'],
            'membre_id' => ['required', 'exists:membres,id'],
            'montant' => ['nullable', 'numeric', 'min:0'],
            'date' => ['required', 'date'],
            'details' => ['nullable', 'string', 'max:255'],
            'user_id' => ['required', 'exists:users,id'],
        ];
    }
}