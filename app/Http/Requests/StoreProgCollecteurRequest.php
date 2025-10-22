<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProgCollecteurRequest extends FormRequest
{
    public $progCollecteurIdToIgnore = null;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $uniqueRule = Rule::unique('collecteur_progs')->where(function ($query) {
            return $query->where('type_id', $this->type_id)
                         ->where('cycle_id', $this->cycle_id);
        });

        if ($this->progCollecteurIdToIgnore) {
            $uniqueRule->ignore($this->progCollecteurIdToIgnore);
        }

        return [
            'collecteur_id' => ['required', 'integer', 'exists:collecteurs,id', $uniqueRule],
            'type_id' => ['required', 'integer', 'exists:types,id'],
            'cycle_id' => ['required', 'integer', 'exists:cycles,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }

}
