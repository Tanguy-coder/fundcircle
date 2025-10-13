<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCollecteRequest extends FormRequest
{
    public $collecteIdToIgnore = null;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'adhesion_id' => ['required', 'integer', 'exists:adhesions,id'],
            'membre_id' => ['required', 'integer', 'exists:membres,id'],
            'collecteur_id' => ['required', 'integer', 'exists:collecteurs,id'],
            'seance_id' => ['required', 'integer', 'exists:seances,id'],
            'montant' => ['nullable', 'numeric', 'min:0'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
