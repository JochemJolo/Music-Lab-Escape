<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitAnswerRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'answer' => ['required', 'array'],
            'answer.option_id' => ['required', 'integer'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'answer.required' => 'Kies een antwoord.',
            'answer.array' => 'Kies een antwoord.',
            'answer.option_id.required' => 'Kies een antwoord.',
            'answer.option_id.integer' => 'Kies een antwoord.',
        ];
    }
}
