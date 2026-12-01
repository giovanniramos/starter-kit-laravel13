<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConsultarCnpjRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $cnpj = (string) $this->route('cnpj');

        $this->merge([
            'cnpj' => preg_replace('/[.\/-]/', '', $cnpj),
        ]);
    }

    public function rules(): array
    {
        return [
            'cnpj' => ['required', 'string', 'regex:/^[A-Z0-9]{12}[0-9]{2}$/i'],
        ];
    }

    public function messages(): array
    {
        return [
            'cnpj.required' => 'Informe um CNPJ para realizar a consulta.',
            'cnpj.regex' => 'O CNPJ deve conter 14 caracteres alfanuméricos e terminar com dois números.',
        ];
    }
}
