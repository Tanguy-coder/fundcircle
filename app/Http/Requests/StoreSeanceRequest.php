<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSeanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cycle_id' => ['required', 'integer', 'exists:cycles,id'],
            'date' => ['required', 'date'],
            'is_active' => ['required', 'boolean'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
