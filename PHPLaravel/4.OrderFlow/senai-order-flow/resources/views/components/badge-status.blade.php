@props(['status'])

@php
    // cor da etiqueta conforme o status do pedido ou do credito
    $config = match(strtoupper((string) $status)) {
        'APROVADO', 'FATURADO', 'VIP' => ['fundo' => '#166534', 'texto' => '#bbf7d0'],
        'PENDENTE'                     => ['fundo' => '#854d0e', 'texto' => '#fef08a'],
        'CANCELADO', 'BLOQUEADO'       => ['fundo' => '#991b1b', 'texto' => '#fecaca'],
        default                        => ['fundo' => '#334155', 'texto' => '#cbd5e1'],
    };
@endphp

<span style="background: {{ $config['fundo'] }}; color: {{ $config['texto'] }}; padding: 3px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: bold;">
    {{ $status }}
</span>
