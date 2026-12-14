<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Pedido extends Model {
    protected $table = 'pedidos';

    protected $fillable = [
        'cliente_id',
        'numero_pedido',
        'status',
        'data_pedido',
        'valor_total'
    ];

    public function cliente(): BelongsTo {
        return $this->belongsTo(Cliente::class);
    }

    // N:N com produtos, trazendo a quantidade e o preco da tabela pivo
    public function produtos(): BelongsToMany {
        return $this->belongsToMany(Produto::class, 'itens_pedido')
            ->withPivot('quantidade', 'preco_unitario')
            ->withTimestamps();
    }

    // semana 19: um pedido pode ter entregas
    public function entregas(): HasMany {
        return $this->hasMany(Entrega::class);
    }

    // escopo local: apenas pedidos aprovados
    public function scopeAprovados(Builder $query): Builder {
        return $query->where('status', 'APROVADO');
    }

    // escopo local: ordem cronologica decrescente
    public function scopeRecentes(Builder $query): Builder {
        return $query->orderByDesc('data_pedido');
    }
}
