<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class JoinSessionRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:12'],
            'name' => ['required', 'string', 'max:20'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Vul de sessiecode in.',
            'code.string' => 'De sessiecode klopt niet.',
            'code.max' => 'De sessiecode is te lang.',
            'name.required' => 'Vul je naam in.',
            'name.string' => 'Vul je naam in.',
            'name.max' => 'Je naam mag hoogstens 20 letters lang zijn.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $code = $this->input('code');
        $name = $this->input('name');

        $this->merge([
            'code' => is_string($code) ? Str::upper(trim($code)) : $code,
            'name' => is_string($name) ? trim($name) : $name,
        ]);
    }
}
