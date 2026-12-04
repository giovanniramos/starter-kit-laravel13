<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BrasilApiCepTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_consults_cep_successfully_and_caches_repeated_calls(): void
    {
        Http::fake([
            '*/cep/v2/89010025' => Http::response([
                'cep' => '89010025',
                'state' => 'SC',
                'city' => 'Blumenau',
                'neighborhood' => 'Centro',
                'street' => 'Rua Doutor Luiz de Freitas Melro',
                'timezoneName' => 'America/Sao_Paulo',
                'location' => [
                    'type' => 'Point',
                    'coordinates' => [
                        'longitude' => '-49.0629788',
                        'latitude' => '-26.9244749',
                    ],
                ],
                'ibge' => [
                    'city' => '4202404',
                    'state' => '42',
                ],
            ], 200),
        ]);

        $expected = [
            'data' => [
                'cep' => '89010025',
                'logradouro' => 'Rua Doutor Luiz de Freitas Melro',
                'bairro' => 'Centro',
                'cidade' => 'Blumenau',
                'uf' => 'SC',
                'ibge_cidade' => '4202404',
                'ibge_uf' => '42',
                'timezone' => 'America/Sao_Paulo',
                'coordenadas' => [
                    'latitude' => '-26.9244749',
                    'longitude' => '-49.0629788',
                ],
            ],
        ];

        $this->getJson('/api/cep/89010025')
            ->assertOk()
            ->assertExactJson($expected);

        // Segunda chamada com máscara deve retornar do cache sem nova requisição HTTP
        $this->getJson('/api/cep/89010-025')
            ->assertOk()
            ->assertExactJson($expected);

        Http::assertSentCount(1);
    }

    public function test_handles_empty_coordinates_gracefully(): void
    {
        Http::fake([
            '*/cep/v2/78005000' => Http::response([
                'cep' => '78005000',
                'state' => 'MT',
                'city' => 'Cuiabá',
                'neighborhood' => 'Centro Norte',
                'street' => 'Avenida Getúlio Vargas',
                'location' => [
                    'type' => 'Point',
                    'coordinates' => [],
                ],
            ], 200),
        ]);

        $this->getJson('/api/cep/78005000')
            ->assertOk()
            ->assertJsonPath('data.cidade', 'Cuiabá')
            ->assertJsonPath('data.uf', 'MT')
            ->assertJsonPath('data.coordenadas', null);
    }

    public function test_rejects_malformed_cep_before_calling_external_api(): void
    {
        Http::fake();

        $this->getJson('/api/cep/12345')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['cep']);

        Http::assertNothingSent();
    }

    public function test_maps_brasilapi_400_to_422_without_caching(): void
    {
        Http::fake([
            '*/cep/v2/89010025' => Http::response(['message' => 'CEP inválido'], 400),
        ]);

        $this->getJson('/api/cep/89010025')
            ->assertUnprocessable()
            ->assertExactJson(['message' => 'O CEP informado é inválido.']);

        $this->assertFalse(Cache::has('brasilapi:cep:89010025'));
    }

    public function test_maps_brasilapi_404_to_404_without_caching(): void
    {
        Http::fake([
            '*/cep/v2/89010025' => Http::response(['message' => 'CEP não encontrado'], 404),
        ]);

        $this->getJson('/api/cep/89010025')
            ->assertNotFound()
            ->assertExactJson(['message' => 'CEP não encontrado na base consultada.']);

        $this->assertFalse(Cache::has('brasilapi:cep:89010025'));
    }

    public function test_maps_brasilapi_500_to_503_without_caching(): void
    {
        Http::fake([
            '*/cep/v2/89010025' => Http::response(['message' => 'Internal server error'], 500),
        ]);

        $this->getJson('/api/cep/89010025')
            ->assertServiceUnavailable()
            ->assertExactJson([
                'message' => 'A consulta de CEP está temporariamente indisponível. Tente novamente em instantes.',
            ]);

        $this->assertFalse(Cache::has('brasilapi:cep:89010025'));
    }

    public function test_maps_connection_failure_to_503_without_caching(): void
    {
        Http::fake([
            '*/cep/v2/89010025' => fn() => throw new ConnectionException('Connection timed out'),
        ]);

        $this->getJson('/api/cep/89010025')
            ->assertServiceUnavailable()
            ->assertExactJson([
                'message' => 'A consulta de CEP está temporariamente indisponível. Tente novamente em instantes.',
            ]);

        $this->assertFalse(Cache::has('brasilapi:cep:89010025'));
    }
}
