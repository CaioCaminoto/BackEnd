<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

final class Cliente extends Model {
    protected $table = 'clientes';

    protected $fillable = [
        'razao_social',
        'cnpj',
        'email',
        'telefone'
    ];

    // relacionamento 1:1 (cada cliente tem um perfil financeiro)
    public function perfilFinanceiro(): HasOne {
        return $this->hasOne(PerfilFinanceiro::class);
    }

    // relacionamento 1:N (um cliente faz varios pedidos)
    public function pedidos(): HasMany {
        return $this->hasMany(Pedido::class);
    }
}
