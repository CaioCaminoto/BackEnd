<?php
declare(strict_types=1);
// Lista Semana 12 - Ex 4 - Exclusão segura via POST
// rodar com: php -S localhost:8000 ex04_exclusao_produto.php
// testar: http://localhost:8000/produtos e clicar em Excluir

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/vendor/autoload.php';

use App\Core\Roteador;
use App\Controllers\ProdutoController;

$roteador = new Roteador();
$roteador->registrar('GET', '/produtos', [ProdutoController::class, 'listar']);

//exclusão so por POST (com token CSRF), nunca por GET
$roteador->registrar('POST', '/produtos/excluir', [ProdutoController::class, 'excluir']);

$roteador->despachar($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
