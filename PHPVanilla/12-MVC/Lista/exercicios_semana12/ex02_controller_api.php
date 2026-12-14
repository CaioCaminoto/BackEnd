<?php
declare(strict_types=1);
// Lista Semana 12 - Ex 2 - Rota de API retornando JSON
// rodar com: php -S localhost:8000 ex02_controller_api.php
// testar: http://localhost:8000/api/produtos

require_once __DIR__ . '/vendor/autoload.php';

use App\Core\Roteador;
use App\Controllers\ProdutoController;

$roteador = new Roteador();

//o apiListar usa o renderizarJson() do Controller base
$roteador->registrar('GET', '/api/produtos', [ProdutoController::class, 'apiListar']);

$roteador->despachar($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
