<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Equipamento;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Equipamento>
 */
class EquipamentoFactory extends Factory
{
    /**
     * Define o estado padrao de um equipamento industrial.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tag' => strtoupper(fake()->unique()->bothify('??-###')),
            'nome' => fake()->randomElement([
                'Torno CNC 5 Eixos',
                'Prensa Hidraulica 200t',
                'Robo Soldador MIG',
                'Fresadora Vertical',
                'Esteira Transportadora',
            ]),
            'setor' => fake()->randomElement(['Usinagem', 'Estampagem', 'Soldagem', 'Montagem']),
            'criticidade' => fake()->randomElement(['BAIXA', 'MEDIA', 'ALTA', 'CRITICA']),
            'status' => fake()->randomElement(['OPERANDO', 'OPERANDO', 'MANUTENCAO', 'PARADO']),
        ];
    }
}
