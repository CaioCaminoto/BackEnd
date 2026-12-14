@props(['titulo', 'valor', 'cor' => '#38bdf8'])

<div style="background: #0f172a; padding: 18px; border-radius: 8px; border: 1px solid #334155; text-align: center;">
    <span style="font-size: 0.78rem; color: #94a3b8; font-weight: bold;">{{ $titulo }}</span>
    <strong style="display: block; font-size: 1.8rem; color: {{ $cor }}; margin-top: 6px;">{{ $valor }}</strong>
</div>
