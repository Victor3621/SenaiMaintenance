<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Equipamento;
use App\Models\OrdemServico;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Popula a agenda de manutencao com ordens de demonstracao.
 */
class OrdemServicoSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Cria ordens vinculadas aos equipamentos ja cadastrados.
     */
    public function run(): void
    {
        $ordens = [
            ['tag' => 'CNC-001', 'codigo' => 'OS-DEMO-0001', 'titulo' => 'Superaquecimento do mancal frontal', 'tipo' => 'CORRETIVA', 'prioridade' => 'CRITICA', 'status' => 'ABERTA', 'tecnico' => 'Carlos Eduardo'],
            ['tag' => 'PRN-014', 'codigo' => 'OS-DEMO-0002', 'titulo' => 'Verificacao de vazamento hidraulico', 'tipo' => 'PREDITIVA', 'prioridade' => 'ALTA', 'status' => 'EM_ANDAMENTO', 'tecnico' => 'Ana Paula'],
            ['tag' => 'ROB-027', 'codigo' => 'OS-DEMO-0003', 'titulo' => 'Calibracao de eixo do robos soldador', 'tipo' => 'PREVENTIVA', 'prioridade' => 'MEDIA', 'status' => 'CONCLUIDA', 'tecnico' => 'Rafael Souza'],
            ['tag' => 'FRS-009', 'codigo' => 'OS-DEMO-0004', 'titulo' => 'Troca de correia de transmissao', 'tipo' => 'PREVENTIVA', 'prioridade' => 'BAIXA', 'status' => 'ABERTA', 'tecnico' => 'Juliana Lima'],
        ];

        foreach ($ordens as $ordem) {
            $this->criarOrdem($ordem);
        }
    }

    /**
     * Cria uma ordem de demonstracao a partir da tag do equipamento.
     *
     * @param  array<string, string>  $ordem
     */
    private function criarOrdem(array $ordem): void
    {
        $equipamento = Equipamento::query()->where('tag', $ordem['tag'])->firstOrFail();
        unset($ordem['tag']);

        OrdemServico::query()->firstOrCreate(
            ['codigo' => $ordem['codigo']],
            $ordem + [
                'equipamento_id' => $equipamento->id,
                'data_abertura' => now()->toDateString(),
                'prazo_limite' => now()->addDays(7)->toDateString(),
            ],
        );
    }
}
