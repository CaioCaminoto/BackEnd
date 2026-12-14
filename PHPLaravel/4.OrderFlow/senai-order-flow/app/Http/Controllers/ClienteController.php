<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Contracts\View\View;

final class ClienteController extends Controller {
    /**
     * Lista clientes e seus perfis de credito pela relacao 1:1.
     */
    public function index(): View {
        $clientes = Cliente::with('perfilFinanceiro')
            ->withCount('pedidos')
            ->orderBy('razao_social')
            ->get();

        return view('clientes.index', [
            'clientes' => $clientes,
            'titulo'   => 'Carteira de Clientes Industriais Homologados'
        ]);
    }
}
