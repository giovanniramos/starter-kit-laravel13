<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class EmpresaWebTest extends TestCase
{
    public function test_renders_empresas_index_page(): void
    {
        $this->withoutVite()
            ->get(route('empresas.index'))
            ->assertOk()
            ->assertViewIs('empresas.index')
            ->assertSee('Empresas');
    }
}
