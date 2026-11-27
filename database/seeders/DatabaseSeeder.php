<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Ponto de entrada da populate inicial do banco de dados.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Executa as seeders na ordem exigida pelas chaves estrangeiras.
     */
    public function run(): void
    {
        $this->call([
            EquipamentoSeeder::class,
            OrdemServicoSeeder::class,
        ]);
    }
}
