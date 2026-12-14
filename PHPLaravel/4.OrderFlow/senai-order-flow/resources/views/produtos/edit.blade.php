@extends('layouts.app')

@section('titulo', 'Editar Produto')

@section('conteudo')
<div class="card" style="max-width: 650px; margin: 0 auto;">
    <h2>Editar Produto — {{ $produto->sku }}</h2>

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

    <form action="{{ route('produtos.update', $produto) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="campo">
            <label for="categoria_id">Categoria</label>
            <select name="categoria_id" id="categoria_id">
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected(old('categoria_id', $produto->categoria_id) == $categoria->id)>
                        {{ $categoria->nome }}
                    </option>
                @endforeach
            </select>
            @error('categoria_id') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label for="sku">Código SKU</label>
            <input type="text" name="sku" id="sku" value="{{ old('sku', $produto->sku) }}">
            @error('sku') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div class="campo">
            <label for="nome">Nome do Produto</label>
            <input type="text" name="nome" id="nome" value="{{ old('nome', $produto->nome) }}">
            @error('nome') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="campo">
                <label for="preco">Preço Unitário (R$)</label>
                <input type="number" step="0.01" name="preco" id="preco" value="{{ old('preco', $produto->preco) }}">
                @error('preco') <span class="erro-campo">{{ $message }}</span> @enderror
            </div>
            <div class="campo">
                <label for="estoque">Estoque</label>
                <input type="number" name="estoque" id="estoque" value="{{ old('estoque', $produto->estoque) }}">
                @error('estoque') <span class="erro-campo">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="campo">
            <label for="imagem">Trocar Foto (opcional)</label>
            @if($produto->imagem)
                <img src="{{ asset('storage/' . $produto->imagem) }}" alt="{{ $produto->nome }}" style="display: block; width: 80px; margin-bottom: 8px; border-radius: 4px;">
            @endif
            <input type="file" name="imagem" id="imagem">
            @error('imagem') <span class="erro-campo">{{ $message }}</span> @enderror
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;">
            <a href="{{ route('produtos.index') }}" style="color: #94a3b8; text-decoration: none;">← Cancelar</a>
            <button type="submit" class="btn" style="background: #059669;">Atualizar Produto</button>
        </div>
    </form>
</div>
@endsection
