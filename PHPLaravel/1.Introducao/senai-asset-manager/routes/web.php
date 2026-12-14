<?php
declare(strict_types=1);

use App\Http\Controllers\AtivoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\FornecedorController;
use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

Route::get("/", [AtivoController::class, "index"])->name("ativos.index");

//rota de Infrastrutura json
Route::get("/status", [AtivoController::class, "status"])->name("ativos.status");


//Criar as rotas nomeadas para Clientes -> para filtro por setor
Route::get("/clientes/setor/{setor?}",
[ClienteController::class, "filtrarPorSetor"])
    ->name("clientes.setor");

//Lista Semana 14 - Ex 3 - ip e navegador de quem fez a requisição
Route::get("/clientes/origem", [ClienteController::class, "origemRequisicao"])
    ->name("clientes.origem");

//Rota RESTful (GET, POST, PUT/PATCH, DELETE)
Route::resource("clientes", ClienteController::class)->whereNumber("cliente");

//Lista Semana 14 - Ex 1 - cliente numerico e ano com 4 digitos
Route::get("/clientes/{cliente}/contratos/{ano}", [ClienteController::class, "contratosPorAno"])
    ->whereNumber("cliente")
    ->where("ano", "[0-9]{4}")
    ->name("clientes.contratos");

//Lista Semana 14 - Ex 5 - PATCH so para alterar o status
Route::patch("/clientes/{id}/status", [ClienteController::class, "alterarStatus"])
    ->whereNumber("id")
    ->name("clientes.status");

//Lista Semana 14 - Ex 2 - fornecedores somente leitura
// conferir com: php artisan route:list --path=fornecedores
Route::resource("fornecedores", FornecedorController::class)
    ->only(["index", "show"])
    ->parameters(["fornecedores" => "id"])
    ->whereNumber("id");

//Lista Semana 14 - Ex 4 - grupo administrativo com prefixo /admin e nome admin.
Route::prefix("admin")
    ->name("admin.")
    ->middleware("throttle:60,1")
    ->group(function () {
        Route::get("/auditoria/clientes", [ClienteController::class, "auditoriaClientes"])
            ->name("auditoria.clientes");
    });


//Criar as rotas nomeadas para Produtos -> para filtro por categoria
Route::get("/produtos/categoria/{categoria?}",
[ProdutoController::class, "filtrarPorCategoria"])
    ->name("produtos.categoria");

//Rota RESTful (GET, POST, PUT/PATCH, DELETE)
Route::resource("produtos", ProdutoController::class)->whereNumber("produto");