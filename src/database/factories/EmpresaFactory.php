<?php

namespace Database\Factories;

use App\Models\Empresa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Empresa>
 */
class EmpresaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'razao_social'  => fake()->company() . ' LTDA',
            'nome_fantasia' => fake()->company(),
            'cnpj'          => fake()->unique()->numerify('##.###.###/0001-##'),
            'email'         => fake()->companyEmail(),
            'telefone'      => fake()->numerify('(65) 9####-####'),
            'cidade'        => fake()->city(),
            'uf'            => fake()->stateAbbr(),
            'ativo'         => fake()->boolean(85),
        ];
    }
}
