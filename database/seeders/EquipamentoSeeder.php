<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Equipamento;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Popula o parque de maquinas com ativos de demonstracao do laboratorio.
 */
class EquipamentoSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Cria os equipamentos usados nos testes de homologacao.
     */
    public function run(): void
    {
        $equipamentos = [
            ['tag' => 'CNC-001', 'nome' => 'Torno CNC 5 Eixos Romi', 'setor' => 'Usinagem', 'criticidade' => 'CRITICA', 'status' => 'OPERANDO'],
            ['tag' => 'PRN-014', 'nome' => 'Prensa Hidraulica 200t', 'setor' => 'Estampagem', 'criticidade' => 'ALTA', 'status' => 'MANUTENCAO'],
            ['tag' => 'ROB-027', 'nome' => 'Robo Soldador MIG', 'setor' => 'Soldagem', 'criticidade' => 'ALTA', 'status' => 'OPERANDO'],
            ['tag' => 'FRS-009', 'nome' => 'Fresadora Vertical', 'setor' => 'Usinagem', 'criticidade' => 'MEDIA', 'status' => 'OPERANDO'],
            ['tag' => 'EST-032', 'nome' => 'Esteira Transportadora', 'setor' => 'Montagem', 'criticidade' => 'BAIXA', 'status' => 'PARADO'],
        ];

        foreach ($equipamentos as $equipamento) {
            Equipamento::query()->firstOrCreate(['tag' => $equipamento['tag']], $equipamento);
        }
    }
}
