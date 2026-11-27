@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')
<div class="card" style="max-width: 650px; margin: 0 auto;">
    <h2>{{ $titulo }}</h2>
    <p style="color: #94a3b8; font-size: 0.85rem;">Atualize os dados técnicos da intervenção de manutenção.</p>

    <form action="{{ route('ordens.update', $ordem) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">Título da Ocorrência</label>
            <input type="text" name="titulo" value="{{ old('titulo', $ordem->titulo) }}" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #475569; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">Equipamento Alvo</label>
            <select name="equipamento_id" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #475569; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
                <option value="">-- Selecione a Máquina --</option>
                @foreach($equipamentos as $e)
                    <option value="{{ $e->id }}" @selected(old('equipamento_id', $ordem->equipamento_id) == $e->id)>{{ $e->tag }} - {{ $e->nome }} ({{ $e->setor }})</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">Tipo de Manutenção</label>
            <select name="tipo" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #475569; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
                @foreach(['PREVENTIVA' => 'Preventiva', 'CORRETIVA' => 'Corretiva', 'PREDITIVA' => 'Preditiva'] as $valor => $rotulo)
                    <option value="{{ $valor }}" @selected(old('tipo', $ordem->tipo) === $valor)>{{ $rotulo }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">Grau de Prioridade</label>
            <select name="prioridade" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #475569; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
                @foreach(['BAIXA' => 'Baixa', 'MEDIA' => 'Média', 'ALTA' => 'Alta', 'CRITICA' => 'Crítica'] as $valor => $rotulo)
                    <option value="{{ $valor }}" @selected(old('prioridade', $ordem->prioridade) === $valor)>{{ $rotulo }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">Status da Ordem</label>
            <select name="status" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #475569; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
                @foreach(['ABERTA' => 'Aberta', 'EM_ANDAMENTO' => 'Em Andamento', 'CONCLUIDA' => 'Concluída'] as $valor => $rotulo)
                    <option value="{{ $valor }}" @selected(old('status', $ordem->status) === $valor)>{{ $rotulo }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">Técnico Responsável</label>
            <input type="text" name="tecnico" value="{{ old('tecnico', $ordem->tecnico) }}" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #475569; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">Prazo Limite</label>
            <input type="date" name="prazo_limite" value="{{ old('prazo_limite', $ordem->prazo_limite?->toDateString()) }}" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #475569; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 25px;">
            <a href="{{ route('ordens.show', $ordem) }}" style="color: #94a3b8; text-decoration: none; font-size: 0.9rem;">← Cancelar</a>
            <button type="submit" class="btn btn-success">Atualizar Ordem</button>
        </div>
    </form>
</div>
@endsection
