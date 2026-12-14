<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// resumo do pedido dentro do JSON da entrega
final class PedidoResumoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'numero_pedido' => $this->numero_pedido,
            'status' => $this->status,
            'valor_total' => (float) $this->valor_total,
            // so entra no JSON se o controller fez o with('pedido.cliente')
            'cliente' => $this->whenLoaded('cliente', fn () => [
                'id' => $this->cliente->id,
                'razao_social' => $this->cliente->razao_social,
            ]),
        ];
    }
}
