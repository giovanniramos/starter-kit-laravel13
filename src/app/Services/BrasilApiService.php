<?php

namespace App\Services;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

class BrasilApiService
{
    /**
     * @return array{razao_social: string, nome_fantasia: ?string, cnpj: string, email: ?string, telefone: ?string, cidade: ?string, uf: ?string}|null
     *
     * @throws RequestException
     */
    public function consultarCnpj(string $cnpj): ?array
    {
        $url = rtrim((string) config('services.brasilapi.base_url'), '/').'/cnpj/v1/'.$cnpj;

        $response = Http::acceptJson()
            ->connectTimeout(2)
            ->timeout(5)
            ->get($url);

        if ($response->notFound()) {
            return null;
        }

        $response->throw();

        $dados = $response->json();

        if (! is_array($dados)) {
            throw new RequestException($response, 'A BrasilAPI retornou uma resposta inválida.');
        }

        return [
            'razao_social' => (string) ($dados['razao_social'] ?? ''),
            'nome_fantasia' => ($dados['nome_fantasia'] ?? null) ?: null,
            'cnpj' => (string) ($dados['cnpj'] ?? $cnpj),
            'email' => ($dados['email'] ?? null) ?: null,
            'telefone' => ($dados['ddd_telefone_1'] ?? null) ?: (($dados['ddd_telefone_2'] ?? null) ?: null),
            'cidade' => ($dados['municipio'] ?? null) ?: null,
            'uf' => ($dados['uf'] ?? null) ?: null,
        ];
    }
}
