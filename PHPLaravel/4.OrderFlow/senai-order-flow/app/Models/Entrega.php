<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Entrega extends Model
{
    protected $fillable = [
        'pedido_id',
        'codigo_rastreio',
        'motorista',
        'status',
        'previsao_entrega',
        'entregue_em',
        'observacoes',
    ];

    // datas viram objetos Carbon (facilita formatar no Resource)
    protected $casts = [
        'previsao_entrega' => 'date',
        'entregue_em' => 'datetime',
    ];

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }
}
