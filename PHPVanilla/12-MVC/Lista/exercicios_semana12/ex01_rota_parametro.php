<?php
declare(strict_types=1);
// Lista Semana 12 - Ex 1 - Rota com parâmetro dinâmico /produtos/{id}
// rodar com: php -S localhost:8000 ex01_rota_parametro.php
// testar: http://localhost:8000/produtos/1 e http://localhost:8000/produtos/9999 (404)

require_once __DIR__ . '/vendor/autoload.php';

use App\Core\Roteador;
use App\Controllers\ProdutoController;

$roteador = new Roteador();
$roteador->registrar('GET', '/produtos', [ProdutoController::class, 'listar']);

//o {id} vira parametro do metodo detalhar(int $id)
$roteador->registrar('GET', '/produtos/{id}', [ProdutoController::class, 'detalhar']);

$roteador->despachar($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
