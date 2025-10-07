<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCollecteurProgRequest extends FormRequest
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
        $collecteurProgId = $this->input('id');

        return [
            'id' => ['nullable', 'exists:collecteur_progs,id'],
            'collecteur_id' => ['required', 'exists:collecteurs,id'],
            'type_id' => ['required', 'exists:types,id'],
            'cycle_id' => ['required', 'exists:cycles,id'],
        ];
    }
}