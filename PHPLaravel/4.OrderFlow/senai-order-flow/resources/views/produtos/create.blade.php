@extends('layouts.app')

@section('titulo', 'Cadastrar Produto')

@section('conteudo')
<div class="card" style="max-width: 650px; margin: 0 auto;">
    <h2>Cadastrar Novo Produto Industrial</h2>

    @if ($errors->any())
        <div class="alerta alerta-erro">
            <strong>Corrija os erros abaixo antes de continuar:</strong>
            <ul style="margin: 6px 0 0 18px; padding: 0;">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- enctype multipart por causa do upload da foto --}}
    <form action="{{ route('produtos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="campo">
            <label for="categoria_id">Categoria</label>
            <select name="categoria_id" id="categoria_id">
                <option value="">Selecione...</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected(old('categoria_id') == $categoria->id)>
                        {{ $categoria->nome }}
                    </option>
                @endforeach
            </select>
            @error('categoria_id') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label for="sku">Código SKU (ex.: PRD-1042)</label>
            <input type="text" name="sku" id="sku" value="{{ old('sku') }}">
            @error('sku') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label for="nome">Nome do Produto</label>
            <input type="text" name="nome" id="nome" value="{{ old('nome') }}">
            @error('nome') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="campo">
                <label for="preco">Preço Unitário (R$)</label>
                <input type="number" step="0.01" name="preco" id="preco" value="{{ old('preco') }}">
                @error('preco') <span class="erro-campo">{{ $message }}</span> @enderror
            </div>
            <div class="campo">
                <label for="estoque">Estoque Inicial</label>
                <input type="number" name="estoque" id="estoque" value="{{ old('estoque', 0) }}">
                @error('estoque') <span class="erro-campo">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="campo">
            <label for="imagem">Foto do Produto (JPG, PNG, WEBP — máx. 2MB)</label>
            <input type="file" name="imagem" id="imagem">
            @error('imagem') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;">
            <a href="{{ route('produtos.index') }}" style="color: #94a3b8; text-decoration: none;">← Cancelar</a>
            <button type="submit" class="btn" style="background: #059669;">Salvar Produto</button>
        </div>
    </form>
</div>
@endsection
