@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')
<div class="card" style="max-width: 650px; margin: 0 auto;">
    <h2>{{ $titulo }}</h2>

    <form action="{{ route('ordens.update', $ordem) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="campo">
            <label>Título da Ocorrência</label>
            <input type="text" name="titulo" value="{{ old('titulo', $ordem->titulo) }}" required>
            @error('titulo') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label>Equipamento Alvo</label>
            <select name="equipamento_id" required>
                @foreach($equipamentos as $e)
                    <option value="{{ $e->id }}" @selected(old('equipamento_id', $ordem->equipamento_id) == $e->id)>{{ $e->tag }} - {{ $e->nome }}</option>
                @endforeach
            </select>
        </div>

        <div class="campo">
            <label>Tipo de Manutenção</label>
            <select name="tipo" required>
                @foreach(['PREVENTIVA', 'CORRETIVA', 'PREDITIVA'] as $tipo)
                    <option value="{{ $tipo }}" @selected(old('tipo', $ordem->tipo) === $tipo)>{{ $tipo }}</option>
                @endforeach
            </select>
        </div>

        <div class="campo">
            <label>Grau de Prioridade</label>
            <select name="prioridade" required>
                @foreach(['BAIXA', 'MEDIA', 'ALTA', 'CRITICA'] as $nivel)
                    <option value="{{ $nivel }}" @selected(old('prioridade', $ordem->prioridade) === $nivel)>{{ $nivel }}</option>
                @endforeach
            </select>
        </div>

        <div class="campo">
            <label>Status da Ordem</label>
            <select name="status" required>
                @foreach(['ABERTA', 'EM_ANDAMENTO', 'CONCLUIDA'] as $st)
                    <option value="{{ $st }}" @selected(old('status', $ordem->status) === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </div>

        <div class="campo">
            <label>Técnico Responsável</label>
            <input type="text" name="tecnico" value="{{ old('tecnico', $ordem->tecnico) }}" required>
            @error('tecnico') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label>Prazo Limite</label>
            <input type="date" name="prazo_limite" value="{{ old('prazo_limite', date('Y-m-d', strtotime($ordem->prazo_limite))) }}" required>
            @error('prazo_limite') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 25px;">
            <a href="{{ route('ordens.show', $ordem) }}" style="color: #94a3b8; text-decoration: none; font-size: 0.9rem;">← Cancelar</a>
            <button type="submit" class="btn btn-success">Atualizar Ordem</button>
        </div>
    </form>
</div>
@endsection
