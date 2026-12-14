<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class PedidoController extends Controller {
    /**
     * Lista os pedidos usando Eager Loading (sem o problema N+1).
     */
    public function index(Request $request): View {
        $statusFiltro = (string) $request->query('status', '');
        $query = Pedido::with(['cliente.perfilFinanceiro', 'produtos.categoria'])
            ->withCount('produtos');

        if ($statusFiltro !== '') {
            $query->where('status', strtoupper($statusFiltro));
        }
        $pedidos = $query->recentes()->paginate(10)->withQueryString();

        return view('pedidos.index', [
            'pedidos'       => $pedidos,
            'statusFiltro'  => $statusFiltro,
            'totalFaturado' => (float) Pedido::aprovados()->sum('valor_total'),
            'totalPedidos'  => Pedido::count()
        ]);
    }

    /**
     * Exibe a ficha do pedido com os itens da tabela pivo.
     */
    public function show(string $numero): View {
        $pedido = Pedido::with(['cliente.perfilFinanceiro', 'produtos.categoria'])
            ->firstWhere('numero_pedido', $numero);

        abort_if(!$pedido, 404, 'Pedido industrial não localizado.');

        return view('pedidos.show', [
            'pedido' => $pedido,
            'titulo' => "Detalhamento: {$pedido->numero_pedido}"
        ]);
    }
}
