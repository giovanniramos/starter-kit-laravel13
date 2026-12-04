<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\CepRule;
use Illuminate\Foundation\Http\FormRequest;

class ConsultarCepRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Injeta o parâmetro de rota sanitizado no bag de validação para que CEPs malformados
     * retornem HTTP 422 de forma consistente em vez de um HTTP 404 genérico de rota.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'cep' => CepRule::sanitize((string) $this->route('cep')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'cep' => ['required', 'string', new CepRule()],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cep.required' => 'Informe um CEP para realizar a consulta.',
        ];
    }
}
