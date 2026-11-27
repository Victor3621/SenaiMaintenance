<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Equipamento;
use App\Models\OrdemServico;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_dashboard(): void
    {
        $this->get('/')->assertRedirect('/dashboard');
    }

    public function test_dashboard_renders_kpis_calculated_from_database(): void
    {
        $operando = Equipamento::factory()->count(3)->create(['status' => 'OPERANDO']);
        Equipamento::factory()->create(['status' => 'PARADO']);
        $equipamentoId = $operando->first()->id;

        OrdemServico::factory()->count(2)->create([
            'equipamento_id' => $equipamentoId,
            'status' => 'ABERTA',
            'prioridade' => 'CRITICA',
        ]);
        OrdemServico::factory()->create([
            'equipamento_id' => $equipamentoId,
            'status' => 'CONCLUIDA',
            'prioridade' => 'CRITICA',
        ]);
        OrdemServico::factory()->create([
            'equipamento_id' => $equipamentoId,
            'status' => 'ABERTA',
            'prioridade' => 'BAIXA',
        ]);

        $this->get('/dashboard')
            ->assertOk()
            ->assertViewIs('dashboard.index')
            ->assertViewHas('totalEquipamentos', 4)
            ->assertViewHas('equipamentosOperando', 3)
            ->assertViewHas('ordensAbertas', 3)
            ->assertViewHas('ordensCriticas', 2)
            ->assertSee('Monitoramento de Manutenção Fabril');
    }

    public function test_dashboard_shows_empty_state_without_orders(): void
    {
        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Nenhuma ordem registrada.');
    }
}
