<?php
declare(strict_types=1);
// Lista Semana 12 - Ex 5 - Filtro por categoria
// rodar com: php -S localhost:8000 ex05_filtro_catalogo.php
// testar: http://localhost:8000/produtos?categoria=Usinagem

require_once __DIR__ . '/vendor/autoload.php';

use App\Core\Roteador;
use App\Controllers\ProdutoController;

$roteador = new Roteador();

//o listar() pega o ?categoria= e chama o Produto::buscarPorCategoria()
$roteador->registrar('GET', '/produtos', [ProdutoController::class, 'listar']);

$roteador->despachar($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
