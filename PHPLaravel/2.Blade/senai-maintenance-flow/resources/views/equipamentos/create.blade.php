@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')
<div class="card" style="max-width: 650px; margin: 0 auto;">
    <h2>{{ $titulo }}</h2>

    <form action="{{ route('equipamentos.store') }}" method="POST">
        @csrf

        <div class="campo">
            <label>TAG do Patrimônio</label>
            <input type="text" name="tag" value="{{ old('tag') }}" required placeholder="Ex.: CNC-01">
            @error('tag') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label>Nome do Equipamento</label>
            <input type="text" name="nome" value="{{ old('nome') }}" required placeholder="Ex.: Torno CNC 5 Eixos Romi">
            @error('nome') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label>Setor Fabril</label>
            <input type="text" name="setor" value="{{ old('setor') }}" required placeholder="Ex.: Usinagem">
            @error('setor') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label>Criticidade</label>
            <select name="criticidade" required>
                @foreach(['BAIXA', 'MEDIA', 'ALTA', 'CRITICA'] as $nivel)
                    <option value="{{ $nivel }}" @selected(old('criticidade') === $nivel)>{{ $nivel }}</option>
                @endforeach
            </select>
        </div>

        <div class="campo">
            <label>Status Operacional</label>
            <select name="status" required>
                @foreach(['OPERANDO', 'MANUTENCAO', 'PARADO'] as $st)
                    <option value="{{ $st }}" @selected(old('status', 'OPERANDO') === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 25px;">
            <a href="{{ route('equipamentos.index') }}" style="color: #94a3b8; text-decoration: none;">← Cancelar</a>
            <button type="submit" class="btn btn-success">Salvar Equipamento</button>
        </div>
    </form>
</div>
@endsection
