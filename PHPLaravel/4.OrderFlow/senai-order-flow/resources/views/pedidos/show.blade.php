@extends('layouts.app')

@section('titulo', $titulo)

@section('conteudo')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #334155; padding-bottom: 15px;">
        <div>
            <h2 style="margin: 0; color: #38bdf8;">{{ $pedido->numero_pedido }}</h2>
            <span style="color: #94a3b8; font-size: 0.85rem;">Emissão em {{ date('d/m/Y', strtotime($pedido->data_pedido)) }}</span>
        </div>
        <x-badge-status :status="$pedido->status" />
    </div>

    <div style="margin: 20px 0; background: #0f172a; padding: 15px; border-radius: 6px; border: 1px solid #334155;">
        <h4 style="margin: 0 0 6px 0; color: #cbd5e1;">Dados do Cliente:</h4>
        <p style="margin: 3px 0;"><strong>Razão Social:</strong> {{ $pedido->cliente->razao_social }} | <strong>CNPJ:</strong> {{ $pedido->cliente->cnpj }}</p>
        <p style="margin: 3px 0;"><strong>Limite de Crédito Disponível:</strong> R$ {{ number_format((float) ($pedido->cliente->perfilFinanceiro->limite_credito ?? 0), 2, ',', '.') }}</p>
    </div>

    <h3 style="margin-top: 25px;">Itens da Cotação (Relacionamento N:N com Tabela Pivô)</h3>
    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Insumo Industrial</th>
                <th>Categoria</th>
                <th>Qtd Solicitada (Pivô)</th>
                <th>Preço Unitário (Pivô)</th>
                <th style="text-align: right;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pedido->produtos as $prod)
                @php
                    $subtotal = $prod->pivot->quantidade * $prod->pivot->preco_unitario;
                @endphp
                <tr>
                    <td><code>{{ $prod->sku }}</code></td>
                    <td><strong>{{ $prod->nome }}</strong></td>
                    <td>{{ $prod->categoria->nome }}</td>
                    <td>{{ $prod->pivot->quantidade }} un</td>
                    <td>R$ {{ number_format((float) $prod->pivot->preco_unitario, 2, ',', '.') }}</td>
                    <td style="text-align: right; color: #4ade80; font-weight: bold;">
                        R$ {{ number_format($subtotal, 2, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="text-align: right; margin-top: 20px;">
        <span style="font-size: 1.1rem; color: #cbd5e1;">Valor Total do Pedido: </span>
        <strong style="font-size: 1.5rem; color: #38bdf8;">R$ {{ number_format((float) $pedido->valor_total, 2, ',', '.') }}</strong>
    </div>

    <div style="margin-top: 25px;">
        <a href="{{ route('pedidos.index') }}" class="btn">← Voltar à Lista de Pedidos</a>
    </div>
</div>
@endsection
