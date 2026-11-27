<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Equipamento;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class EquipamentoControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, string> */
    private function dadosValidos(string $tag = 'CNC-999'): array
    {
        return [
            'tag' => $tag,
            'nome' => 'Torno CNC 5 Eixos',
            'setor' => 'Usinagem',
            'criticidade' => 'ALTA',
            'status' => 'OPERANDO',
        ];
    }

    public function test_index_lists_equipamentos_with_loop_marker(): void
    {
        Equipamento::factory()->count(2)->create();

        $this->get(route('equipamentos.index'))
            ->assertOk()
            ->assertViewIs('equipamentos.index')
            ->assertSee('[Top 1]')
            ->assertSee('Parque de Máquinas e Equipamentos Industriais');
    }

    public function test_store_persists_equipamento_and_redirects(): void
    {
        $resposta = $this->post(route('equipamentos.store'), $this->dadosValidos());

        $resposta->assertRedirect(route('equipamentos.index'))
            ->assertSessionHas('mensagem_sucesso', 'Equipamento cadastrado com sucesso!');
        $this->assertDatabaseHas('equipamentos', $this->dadosValidos());
    }

    public function test_store_rejects_duplicate_tag(): void
    {
        Equipamento::factory()->create(['tag' => 'CNC-999']);

        $this->post(route('equipamentos.store'), $this->dadosValidos())
            ->assertInvalid(['tag' => 'já está em uso']);
        $this->assertDatabaseCount('equipamentos', 1);
    }

    public function test_store_rejects_empty_payload(): void
    {
        $this->post(route('equipamentos.store'), [])
            ->assertInvalid(['tag', 'nome', 'setor', 'criticidade', 'status']);
        $this->assertDatabaseCount('equipamentos', 0);
    }

    public function test_update_persists_changes_and_redirects(): void
    {
        $equipamento = Equipamento::factory()->create();

        $this->put(route('equipamentos.update', $equipamento), $this->dadosValidos('CNC-777'))
            ->assertRedirect(route('equipamentos.index'));
        $this->assertDatabaseHas('equipamentos', ['id' => $equipamento->id, 'tag' => 'CNC-777']);
    }

    public function test_destroy_removes_equipamento(): void
    {
        $equipamento = Equipamento::factory()->create();

        $this->delete(route('equipamentos.destroy', $equipamento))
            ->assertRedirect(route('equipamentos.index'));
        $this->assertModelMissing($equipamento);
    }
}
