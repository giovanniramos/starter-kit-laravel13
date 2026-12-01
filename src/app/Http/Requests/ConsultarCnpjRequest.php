<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\CnpjRule;
use Illuminate\Foundation\Http\FormRequest;

class ConsultarCnpjRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Injeta o parâmetro de rota sanitizado no bag de validação para que CNPJs malformados
     * sigam o fluxo padrão de FormRequest e retornem HTTP 422 de forma consistente.
     */
    /**
     * Injeta o parâmetro de rota sanitizado no bag de validação para que CNPJs malformados
     * sigam o fluxo padrão de FormRequest e retornem HTTP 422 de forma consistente.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'cnpj' => CnpjRule::sanitize((string) $this->route('cnpj')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'cnpj' => ['required', 'string', new CnpjRule()],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cnpj.required' => 'Informe um CNPJ para realizar a consulta.',
        ];
    }
}
