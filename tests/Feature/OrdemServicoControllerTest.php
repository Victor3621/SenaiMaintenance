<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Equipamento;
use App\Models\OrdemServico;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class OrdemServicoControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, mixed> */
    private function dadosValidos(int $equipamentoId): array
    {
        return [
            'titulo' => 'Superaquecimento do mancal frontal',
            'equipamento_id' => $equipamentoId,
            'tipo' => 'CORRETIVA',
            'prioridade' => 'CRITICA',
            'tecnico' => 'Carlos Eduardo',
            'prazo_limite' => now()->addDays(5)->toDateString(),
        ];
    }

    public function test_store_creates_order_with_generated_code_and_redirects(): void
    {
        $equipamento = Equipamento::factory()->create();

        $resposta = $this->post(route('ordens.store'), $this->dadosValidos($equipamento->id));

        $resposta->assertRedirect(route('ordens.index'))
            ->assertSessionHas('mensagem_sucesso', 'Ordem de serviço registrada com sucesso!');
        $this->assertDatabaseHas('ordens_servico', [
            'titulo' => 'Superaquecimento do mancal frontal',
            'equipamento_id' => $equipamento->id,
            'status' => 'ABERTA',
            'data_abertura' => now()->toDateString(),
        ]);
        $this->assertMatchesRegularExpression('/^OS-\d{14}-[A-Z0-9]{4}$/', OrdemServico::query()->value('codigo'));
    }

    public function test_store_rejects_empty_payload(): void
    {
        $this->post(route('ordens.store'), [])
            ->assertInvalid(['titulo', 'equipamento_id', 'tipo', 'prioridade', 'tecnico', 'prazo_limite']);
        $this->assertDatabaseCount('ordens_servico', 0);
    }

    public function test_index_filters_orders_by_status(): void
    {
        $equipamento = Equipamento::factory()->create();
        OrdemServico::factory()->count(2)->create([
            'equipamento_id' => $equipamento->id,
            'status' => 'ABERTA',
        ]);
        OrdemServico::factory()->create([
            'equipamento_id' => $equipamento->id,
            'status' => 'CONCLUIDA',
        ]);

        $this->get(route('ordens.index', ['status' => 'aberta']))
            ->assertOk()
            ->assertViewHas('ordens', fn ($ordens): bool => $ordens->count() === 2
                && $ordens->every(fn (OrdemServico $ordem): bool => $ordem->status === 'ABERTA'));
    }

    public function test_index_shows_empty_state_for_unknown_status(): void
    {
        $this->get(route('ordens.index', ['status' => 'inexistente']))
            ->assertOk()
            ->assertSee('Nenhuma ordem de serviço localizada com os critérios selecionados.');
    }

    public function test_show_returns_ficha_and_print_script_by_codigo(): void
    {
        $ordem = OrdemServico::factory()->create();

        $this->get(route('ordens.show', $ordem))
            ->assertOk()
            ->assertSee($ordem->codigo)
            ->assertSee('Ficha da Máquina Associada')
            ->assertSee('btn-imprimir', false)
            ->assertSee('window.print()', false);
    }

    public function test_show_returns_404_for_unknown_codigo(): void
    {
        $this->get('/ordens/OS-NAO-EXISTE')->assertNotFound();
    }

    public function test_index_escapes_xss_content_from_titulo(): void
    {
        $ordem = OrdemServico::factory()->create([
            'titulo' => "<script>alert('Ataque XSS!')</script>",
        ]);

        $this->get(route('ordens.index'))
            ->assertOk()
            ->assertDontSee("<script>alert('Ataque XSS!')</script>", false)
            ->assertSee('&lt;script&gt;', false)
            ->assertSee($ordem->codigo);
    }

    public function test_update_persists_status_and_redirects_to_ficha(): void
    {
        $ordem = OrdemServico::factory()->create();
        $dados = $this->dadosValidos($ordem->equipamento_id);
        $dados['status'] = 'CONCLUIDA';

        $this->put(route('ordens.update', $ordem), $dados)
            ->assertRedirect(route('ordens.show', $ordem));
        $this->assertDatabaseHas('ordens_servico', ['id' => $ordem->id, 'status' => 'CONCLUIDA']);
    }

    public function test_destroy_removes_order(): void
    {
        $ordem = OrdemServico::factory()->create();

        $this->delete(route('ordens.destroy', $ordem))
            ->assertRedirect(route('ordens.index'));
        $this->assertModelMissing($ordem);
    }
}
