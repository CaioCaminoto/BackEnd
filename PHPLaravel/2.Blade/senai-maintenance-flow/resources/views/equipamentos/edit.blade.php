@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')
<div class="card" style="max-width: 650px; margin: 0 auto;">
    <h2>{{ $titulo }} — {{ $equipamento->tag }}</h2>

    <form action="{{ route('equipamentos.update', $equipamento) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="campo">
            <label>TAG do Patrimônio</label>
            <input type="text" name="tag" value="{{ old('tag', $equipamento->tag) }}" required>
            @error('tag') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label>Nome do Equipamento</label>
            <input type="text" name="nome" value="{{ old('nome', $equipamento->nome) }}" required>
            @error('nome') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label>Setor Fabril</label>
            <input type="text" name="setor" value="{{ old('setor', $equipamento->setor) }}" required>
            @error('setor') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label>Criticidade</label>
            <select name="criticidade" required>
                @foreach(['BAIXA', 'MEDIA', 'ALTA', 'CRITICA'] as $nivel)
                    <option value="{{ $nivel }}" @selected(old('criticidade', $equipamento->criticidade) === $nivel)>{{ $nivel }}</option>
                @endforeach
            </select>
        </div>

        <div class="campo">
            <label>Status Operacional</label>
            <select name="status" required>
                @foreach(['OPERANDO', 'MANUTENCAO', 'PARADO'] as $st)
                    <option value="{{ $st }}" @selected(old('status', $equipamento->status) === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 25px;">
            <a href="{{ route('equipamentos.index') }}" style="color: #94a3b8; text-decoration: none;">← Cancelar</a>
            <button type="submit" class="btn btn-success">Atualizar Equipamento</button>
        </div>
    </form>
</div>
@endsection
