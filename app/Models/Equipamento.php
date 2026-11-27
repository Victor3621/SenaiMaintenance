<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\EquipamentoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Eloquent que representa os equipamentos do parque fabril.
 */
final class Equipamento extends Model
{
    /** @use HasFactory<EquipamentoFactory> */
    use HasFactory;

    /**
     * Atributos que podem ser preenchidos em massa.
     *
     * @var array<int, string>
     */
    protected $fillable = ['tag', 'nome', 'setor', 'criticidade', 'status'];

    /**
     * Retorna as ordens de servico vinculadas ao equipamento.
     */
    public function ordensServico(): HasMany
    {
        return $this->hasMany(OrdemServico::class);
    }
}
