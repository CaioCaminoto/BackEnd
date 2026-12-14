<?php

declare(strict_types=1);

use App\Http\Controllers\Api\EntregaController;
use Illuminate\Support\Facades\Route;

// semana 19: API de entregas (index, store, show, update, destroy)
Route::apiResource('entregas', EntregaController::class);
