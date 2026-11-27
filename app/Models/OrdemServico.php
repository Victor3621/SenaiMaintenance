<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\OrdemServicoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Eloquent que representa as ordens de servico de manutencao.
 */
final class OrdemServico extends Model
{
    /** @use HasFactory<OrdemServicoFactory> */
    use HasFactory;

    /**
     * Nome da tabela, que nao segue o plural padrao do Eloquent.
     *
     * @var string
     */
    protected $table = 'ordens_servico';

    /**
     * Atributos que podem ser preenchidos em massa.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'codigo',
        'titulo',
        'equipamento_id',
        'tipo',
        'prioridade',
        'status',
        'tecnico',
        'data_abertura',
        'prazo_limite',
    ];

    /**
     * Converte as datas de abertura e prazo para instancias de data.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data_abertura' => 'date:Y-m-d',
            'prazo_limite' => 'date:Y-m-d',
        ];
    }

    /**
     * Retorna o equipamento associado a esta ordem de servico.
     */
    public function equipamento(): BelongsTo
    {
        return $this->belongsTo(Equipamento::class);
    }

    /**
     * Define o campo codigo como chave de rota no Route Model Binding.
     */
    public function getRouteKeyName(): string
    {
        return 'codigo';
    }
}
