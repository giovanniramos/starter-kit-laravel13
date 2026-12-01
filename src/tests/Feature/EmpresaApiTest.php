<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmpresaApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_normalizes_cnpj_and_prevents_duplicates_across_mask_formats(): void
    {
        $this->postJson('/api/empresas', [
            'razao_social' => 'OPEN KNOWLEDGE BRASIL',
            'cnpj' => '19131243000197',
            'uf' => 'sp',
            'ativo' => true,
        ])
            ->assertCreated()
            ->assertJsonPath('data.cnpj', '19.131.243/0001-97')
            ->assertJsonPath('data.uf', 'SP');

        // Mesmo CNPJ agora enviado com máscara deve falhar na unicidade
        $this->postJson('/api/empresas', [
            'razao_social' => 'OUTRA EMPRESA',
            'cnpj' => '19.131.243/0001-97',
            'ativo' => true,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['cnpj']);
    }

    public function test_rejects_invalid_cnpj_format_on_store(): void
    {
        $this->postJson('/api/empresas', [
            'razao_social' => 'EMPRESA INVALIDA',
            'cnpj' => '12345',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['cnpj']);
    }
}
