<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmpresaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $empresaId = $this->route('empresa')?->id;

        return [
            'razao_social'  => ['required', 'string', 'max:255'],
            'nome_fantasia' => ['nullable', 'string', 'max:255'],
            'cnpj'          => [
                'required',
                'string',
                'max:18',
                Rule::unique('empresas', 'cnpj')->ignore($empresaId),
            ],
            'email'         => ['nullable', 'email', 'max:255'],
            'telefone'      => ['nullable', 'string', 'max:20'],
            'cidade'        => ['nullable', 'string', 'max:255'],
            'uf'            => ['nullable', 'string', 'size:2'],
            'ativo'         => ['boolean'],
        ];
    }
}
