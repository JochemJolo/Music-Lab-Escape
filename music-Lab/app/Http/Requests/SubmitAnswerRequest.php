<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitAnswerRequest extends FormRequest
{
    /**
     * De structuur verschilt per puzzeltype: A en B sturen één `option_id`,
     * C stuurt vier `fragment_id` → `option_id`-paren. De service controleert
     * daarna of de payload bij het type en de puzzel past.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'answer' => ['required', 'array'],
            'answer.option_id' => ['nullable', 'integer'],
            'answer.pairs' => ['nullable', 'array', 'max:4'],
            'answer.pairs.*' => ['array'],
            'answer.pairs.*.fragment_id' => ['required', 'integer'],
            'answer.pairs.*.option_id' => ['required', 'integer'],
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
            'answer.option_id.integer' => 'Kies een antwoord.',
            'answer.pairs.array' => 'Koppel alle vier de fragmenten aan een instrument.',
            'answer.pairs.max' => 'Koppel alle vier de fragmenten aan een instrument.',
            'answer.pairs.*.array' => 'Koppel alle vier de fragmenten aan een instrument.',
            'answer.pairs.*.fragment_id.required' => 'Koppel alle vier de fragmenten aan een instrument.',
            'answer.pairs.*.fragment_id.integer' => 'Koppel alle vier de fragmenten aan een instrument.',
            'answer.pairs.*.option_id.required' => 'Koppel alle vier de fragmenten aan een instrument.',
            'answer.pairs.*.option_id.integer' => 'Koppel alle vier de fragmenten aan een instrument.',
        ];
    }
}
