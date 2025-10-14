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
            'montant' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    $adhesionId = $this->input('adhesion_id');
                    if ($adhesionId) {
                        $adhesion = \App\Models\Adhesion::find($adhesionId);
                        if ($adhesion && $value > $adhesion->totale_cotise) {
                            $fail("Le montant à restituer (".number_format($value). ") ne peut pas dépasser le total cotisé par l'adhérent (" . number_format($adhesion->totale_cotise) . ").");
                        }
                    }
                },
            ],
            'date' => ['required', 'date', 'before_or_equal:today'],
            'details' => ['nullable', 'string', 'max:255'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
