<?php

declare(strict_types=1);

/**
 * Mensagens de validacao em portugues do Brasil usadas pelo SENAI Maintenance Flow.
 */
return [
    'date' => 'O campo :attribute deve ser uma data válida.',
    'exists' => 'O :attribute selecionado é inválido.',
    'in' => 'O :attribute selecionado é inválido.',
    'max' => [
        'string' => 'O campo :attribute não pode ter mais que :max caracteres.',
    ],
    'min' => [
        'string' => 'O campo :attribute deve ter pelo menos :min caracteres.',
    ],
    'required' => 'O campo :attribute é obrigatório.',
    'string' => 'O campo :attribute deve ser um texto.',
    'unique' => 'O :attribute já está em uso.',

    'attributes' => [
        'tag' => 'TAG do patrimônio',
        'nome' => 'nome do equipamento',
        'setor' => 'setor fabril',
        'criticidade' => 'criticidade',
        'status' => 'status',
        'titulo' => 'título da ocorrência',
        'equipamento_id' => 'equipamento alvo',
        'tipo' => 'tipo de manutenção',
        'prioridade' => 'prioridade',
        'tecnico' => 'técnico responsável',
        'prazo_limite' => 'prazo limite',
    ],
];
