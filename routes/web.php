<?php

declare(strict_types=1);

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipamentoController;
use App\Http\Controllers\OrdemServicoController;
use Illuminate\Support\Facades\Route;

// Redirecionamento da raiz para o painel de controle.
Route::redirect('/', '/dashboard')->name('home');

// Painel executivo com os indicadores de manutencao.
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Modulo de equipamentos industriais (CRUD completo sem tela show).
Route::resource('equipamentos', EquipamentoController::class)->except(['show']);

// Modulo de ordens de servico (binding por codigo, definido no model).
Route::resource('ordens', OrdemServicoController::class)->parameters(['ordens' => 'ordem']);
