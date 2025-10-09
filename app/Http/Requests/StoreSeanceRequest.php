<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSeanceRequest extends FormRequest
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
        $seanceId = $this->input('id');

        return [
            'id' => ['nullable', 'exists:seances,id'],
            'user_id' => ['required', 'exists:users,id'],
            'cycle_id' => ['required', 'exists:cycles,id'],
            'date' => ['required', 'date'],
            'is_active' => ['boolean'],
        ];
    }
}