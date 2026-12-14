<?php

declare(strict_types=1);

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

// redireciona a raiz para os pedidos
Route::redirect('/', '/pedidos');

// rotas de pedidos B2B
Route::prefix('pedidos')->name('pedidos.')->group(function () {
    Route::get('/', [PedidoController::class, 'index'])->name('index');
    Route::get('/{numero}', [PedidoController::class, 'show'])->name('show');
});

// rotas de clientes e perfis financeiros
Route::prefix('clientes')->name('clientes.')->group(function () {
    Route::get('/', [ClienteController::class, 'index'])->name('index');
});

// semana 18: cadastro e edicao de produtos com Form Requests
Route::resource('produtos', ProdutoController::class)->except(['show', 'destroy']);
