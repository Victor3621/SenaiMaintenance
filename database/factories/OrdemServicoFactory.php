<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Equipamento;
use App\Models\OrdemServico;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrdemServico>
 */
class OrdemServicoFactory extends Factory
{
    /**
     * Define o estado padrao de uma ordem de servico.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'codigo' => 'OS-'.fake()->unique()->numerify('##########'),
            'titulo' => fake()->sentence(6),
            'equipamento_id' => Equipamento::factory(),
            'tipo' => fake()->randomElement(['PREVENTIVA', 'CORRETIVA', 'PREDITIVA']),
            'prioridade' => fake()->randomElement(['BAIXA', 'MEDIA', 'ALTA', 'CRITICA']),
            'status' => fake()->randomElement(['ABERTA', 'EM_ANDAMENTO', 'CONCLUIDA']),
            'tecnico' => fake()->name(),
            'data_abertura' => fake()->date(),
            'prazo_limite' => fake()->dateTimeBetween('now', '+30 days'),
        ];
    }
}
