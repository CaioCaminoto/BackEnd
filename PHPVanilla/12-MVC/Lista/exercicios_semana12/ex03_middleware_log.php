<?php
declare(strict_types=1);
// Lista Semana 12 - Ex 3 - Middleware de log de acessos
// rodar com: php -S localhost:8000 ex03_middleware_log.php
// depois de navegar, olhar o arquivo logs/acessos.log

require_once __DIR__ . '/vendor/autoload.php';

use App\Core\Roteador;
use App\Core\Middlewares\LogAcesso;
use App\Controllers\ProdutoController;

$roteador = new Roteador();

//roda antes de despachar pro controller, ate nas rotas que dao 404
$roteador->adicionarMiddleware([LogAcesso::class, 'registrar']);

$roteador->registrar('GET', '/produtos', [ProdutoController::class, 'listar']);
$roteador->registrar('GET', '/produtos/{id}', [ProdutoController::class, 'detalhar']);

$roteador->despachar($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
