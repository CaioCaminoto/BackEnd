<?php

declare(strict_types=1);

use App\Http\Controllers\CatalogoController;
use Illuminate\Support\Facades\Route;

// redireciona a raiz para o catalogo da loja de informatica
Route::redirect('/', '/catalogo');

// rotas do catalogo da loja
Route::prefix('catalogo')->name('catalogo.')->group(function () {
    Route::get('/', [CatalogoController::class, 'index'])->name('index');
});
