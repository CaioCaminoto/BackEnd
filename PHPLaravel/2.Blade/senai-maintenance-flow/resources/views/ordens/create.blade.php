@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')
<div class="card" style="max-width: 650px; margin: 0 auto;">
    <h2>{{ $titulo }}</h2>
    <p style="color: #94a3b8; font-size: 0.85rem;">Preencha os dados técnicos para formalizar a intervenção de manutenção.</p>

    <form action="{{ route('ordens.store') }}" method="POST">
        @csrf

        <div class="campo">
            <label>Título da Ocorrência</label>
            <input type="text" name="titulo" value="{{ old('titulo') }}" required placeholder="Ex.: Superaquecimento do mancal frontal">
            @error('titulo') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label>Equipamento Alvo</label>
            <select name="equipamento_id" required>
                <option value="">-- Selecione a Máquina --</option>
                @foreach($equipamentos as $e)
                    <option value="{{ $e->id }}" @selected(old('equipamento_id') == $e->id)>{{ $e->tag }} - {{ $e->nome }} ({{ $e->setor }})</option>
                @endforeach
            </select>
            @error('equipamento_id') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label>Tipo de Manutenção</label>
            <select name="tipo" required>
                <option value="PREVENTIVA">Preventiva</option>
                <option value="CORRETIVA">Corretiva</option>
                <option value="PREDITIVA">Preditiva</option>
            </select>
        </div>

        <div class="campo">
            <label>Grau de Prioridade</label>
            <select name="prioridade" required>
                <option value="BAIXA">Baixa (Rotina preventiva)</option>
                <option value="MEDIA">Média (Atendimento em até 48h)</option>
                <option value="ALTA">Alta (Risco potencial de parada)</option>
                <option value="CRITICA">Crítica (Linha parada / Emergência)</option>
            </select>
        </div>

        <div class="campo">
            <label>Técnico Responsável</label>
            <input type="text" name="tecnico" value="{{ old('tecnico') }}" required placeholder="Ex.: Carlos Eduardo">
            @error('tecnico') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label>Prazo Limite</label>
            <input type="date" name="prazo_limite" value="{{ old('prazo_limite') }}" required>
            @error('prazo_limite') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 25px;">
            <a href="{{ route('ordens.index') }}" style="color: #94a3b8; text-decoration: none; font-size: 0.9rem;">← Cancelar</a>
            <button type="submit" class="btn btn-success">Registrar Chamado</button>
        </div>
    </form>
</div>
@endsection
