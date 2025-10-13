<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRestitutionRequest extends FormRequest
{
    public $restitutionIdToIgnore = null;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'adhesion_id' => ['required', 'integer', 'exists:adhesions,id'],
            'montant' => ['required', 'numeric', 'min:0'],
            'date_restitution' => ['required', 'date', 'before_or_equal:today'],
            'observation' => ['nullable', 'string', 'max:255'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
