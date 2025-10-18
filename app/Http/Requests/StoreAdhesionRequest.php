<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdhesionRequest extends FormRequest
{
    public $adhesionIdToIgnore = null;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'membre_id' => ['required', 'integer', 'exists:membres,id'],
            'type_id' => ['required', 'integer', 'exists:types,id'],
            'cycle_id' => ['required', 'integer', 'exists:cycles,id'],
            'budjet' => ['nullable', 'numeric'],
            'mise' => ['nullable', 'numeric'],
            'date_adhesion' => ['required', 'date', 'before_or_equal:today'],
            'objectif' => ['nullable', 'string', 'max:255'],
            'observaion' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'budjet' => is_string($this->budjet) ? str_replace(' ', '', $this->budjet) : $this->budjet,
            'mise' => is_string($this->mise) ? str_replace(' ', '', $this->mise) : $this->mise,
        ]);
    }
}
