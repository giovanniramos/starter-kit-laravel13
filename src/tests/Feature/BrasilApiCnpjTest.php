<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BrasilApiCnpjTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_consults_cnpj_successfully_and_caches_repeated_calls(): void
    {
        Http::fake([
            '*/cnpj/v1/19131243000197' => Http::response([
                'cnpj' => '19131243000197',
                'razao_social' => 'OPEN KNOWLEDGE BRASIL',
                'nome_fantasia' => 'REDE PELO CONHECIMENTO LIVRE',
                'email' => null,
                'ddd_telefone_1' => '1123851939',
                'ddd_telefone_2' => '',
                'municipio' => 'SAO PAULO',
                'uf' => 'SP',
            ], 200),
        ]);

        $expected = [
            'data' => [
                'razao_social' => 'OPEN KNOWLEDGE BRASIL',
                'nome_fantasia' => 'REDE PELO CONHECIMENTO LIVRE',
                'cnpj' => '19131243000197',
                'email' => null,
                'telefone' => '1123851939',
                'cidade' => 'SAO PAULO',
                'uf' => 'SP',
            ],
        ];

        $this->getJson('/api/cnpj/19131243000197')
            ->assertOk()
            ->assertExactJson($expected);

        // Segunda chamada com máscara deve retornar do cache sem nova requisição HTTP
        $this->getJson('/api/cnpj/19.131.243/0001-97')
            ->assertOk()
            ->assertExactJson($expected);

        Http::assertSentCount(1);
    }

    public function test_rejects_malformed_cnpj_before_calling_external_api(): void
    {
        Http::fake();

        $this->getJson('/api/cnpj/12345')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['cnpj']);

        Http::assertNothingSent();
    }

    public function test_maps_brasilapi_400_to_422_without_caching(): void
    {
        Http::fake([
            '*/cnpj/v1/19131243000197' => Http::response(['message' => 'CNPJ inválido'], 400),
        ]);

        $this->getJson('/api/cnpj/19131243000197')
            ->assertUnprocessable()
            ->assertExactJson(['message' => 'O CNPJ informado é inválido.']);

        $this->assertFalse(Cache::has('brasilapi:cnpj:19131243000197'));
    }

    public function test_maps_brasilapi_404_to_404_without_caching(): void
    {
        Http::fake([
            '*/cnpj/v1/19131243000197' => Http::response(['message' => 'Not found'], 404),
        ]);

        $this->getJson('/api/cnpj/19131243000197')
            ->assertNotFound()
            ->assertExactJson(['message' => 'CNPJ não encontrado na base consultada.']);

        $this->assertFalse(Cache::has('brasilapi:cnpj:19131243000197'));
    }

    public function test_maps_connection_failure_to_503_without_caching(): void
    {
        Http::fake([
            '*/cnpj/v1/19131243000197' => fn() => throw new ConnectionException('Connection timed out'),
        ]);

        $this->getJson('/api/cnpj/19131243000197')
            ->assertServiceUnavailable()
            ->assertExactJson([
                'message' => 'A consulta de CNPJ está temporariamente indisponível. Tente novamente em instantes.',
            ]);

        $this->assertFalse(Cache::has('brasilapi:cnpj:19131243000197'));
    }
}
