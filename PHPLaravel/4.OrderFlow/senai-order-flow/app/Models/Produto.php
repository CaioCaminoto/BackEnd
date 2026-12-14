<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

final class Produto extends Model {
    protected $table = 'produtos';

    protected $fillable = [
        'categoria_id',
        'sku',
        'nome',
        'preco',
        'estoque',
        'imagem',
    ];

    public function categoria(): BelongsTo {
        return $this->belongsTo(Categoria::class);
    }

    // relacionamento N:N com a tabela pivo itens_pedido
    public function pedidos(): BelongsToMany {
        return $this->belongsToMany(Pedido::class, 'itens_pedido')
            ->withPivot('quantidade', 'preco_unitario')
            ->withTimestamps();
    }
}
