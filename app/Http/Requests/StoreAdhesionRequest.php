<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAdhesionRequest extends FormRequest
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
        $adhesionId = $this->input('id');

        return [
            'id' => ['nullable', 'exists:adhesions,id'],
            'membre_id' => ['required', 'exists:membres,id'],
            'type_id' => ['required', 'exists:types,id'],
            'cycle_id' => ['required', 'exists:cycles,id'],
            'budjet' => ['nullable', 'numeric', 'min:0'],
            'mise' => ['nullable', 'numeric', 'min:0'],
            'date_adhesion' => ['required', 'date|before_or_equal:today'],
            'objectif' => ['nullable', 'string', 'max:255'],
            'observaion' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
            'date_suspension' => ['nullable', 'date'],
            'motif_suspension' => ['nullable', 'string', 'max:255'],
            'totale_cotise' => ['nullable', 'numeric', 'min:0'],
            'user_id' => ['required', 'exists:users,id'],
        ];
    }
}
