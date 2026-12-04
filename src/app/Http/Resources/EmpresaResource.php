<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmpresaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'razao_social'  => $this->razao_social,
            'nome_fantasia' => $this->nome_fantasia,
            'cnpj'          => $this->cnpj,
            'email'         => $this->email,
            'telefone'      => $this->telefone,
            'cidade'        => $this->cidade,
            'uf'            => $this->uf,
            'ativo'         => $this->ativo,
            'created_at'    => $this->created_at?->format('d/m/Y H:i'),
        ];
    }
}
