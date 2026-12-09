<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGameSessionRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'puzzle_set_id' => ['required', 'integer', 'exists:puzzle_sets,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'puzzle_set_id.required' => 'Kies een puzzelset.',
            'puzzle_set_id.integer' => 'Kies een puzzelset.',
            'puzzle_set_id.exists' => 'Deze puzzelset bestaat niet meer. Kies een andere.',
        ];
    }
}
