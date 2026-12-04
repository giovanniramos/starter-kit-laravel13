<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\CnpjRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmpresaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normaliza o CNPJ para o formato canônico com máscara e a UF em maiúsculas antes da validação,
     * garantindo que Rule::unique detecte duplicidades independente de a entrada vir com ou sem máscara.
     */
    protected function prepareForValidation(): void
    {
        if ($this->filled('cnpj')) {
            $this->merge([
                'cnpj' => CnpjRule::format((string) $this->input('cnpj')),
            ]);
        }

        if ($this->filled('uf')) {
            $this->merge([
                'uf' => strtoupper(trim((string) $this->input('uf'))),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $empresaId = $this->route('empresa')?->id;

        return [
            'razao_social' => ['required', 'string', 'max:255'],
            'nome_fantasia' => ['nullable', 'string', 'max:255'],
            'cnpj' => ['required', 'string', 'max:18', new CnpjRule(), Rule::unique('empresas', 'cnpj')->ignore($empresaId)],
            'email' => ['nullable', 'email', 'max:255'],
            'telefone' => ['nullable', 'string', 'max:20'],
            'cidade' => ['nullable', 'string', 'max:255'],
            'uf' => ['nullable', 'string', 'size:2'],
            'ativo' => ['boolean'],
        ];
    }
}
