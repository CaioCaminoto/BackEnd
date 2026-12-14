<?php
declare(strict_types=1);

//ponto unico de entrada com todas as rotas da lista juntas
// composer dump-autoload
// php -S localhost:8000 -t public

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Core\Roteador;
use App\Core\Middlewares\LogAcesso;
use App\Controllers\ProdutoController;

$roteador = new Roteador();
$roteador->adicionarMiddleware([LogAcesso::class, 'registrar']);

$roteador->registrar('GET', '/', [ProdutoController::class, 'listar']);
$roteador->registrar('GET', '/produtos', [ProdutoController::class, 'listar']);
$roteador->registrar('GET', '/produtos/{id}', [ProdutoController::class, 'detalhar']);
$roteador->registrar('POST', '/produtos/excluir', [ProdutoController::class, 'excluir']);
$roteador->registrar('GET', '/api/produtos', [ProdutoController::class, 'apiListar']);

$roteador->despachar($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
