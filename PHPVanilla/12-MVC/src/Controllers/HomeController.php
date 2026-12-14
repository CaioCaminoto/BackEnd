<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Movimentacao;
use App\Models\Produto;

final class HomeController extends Controller {
    //subClasse de controller

    //método index -> renderizar a tela home/index.php
    public function index() : void{
        $totalInsumos = Produto::totalInsumos();
        $totalEstoque = Produto::totalEstoque();
        $ultimasMovimentacoes = Movimentacao::listarHistorico(5);

        $this->renderizar("home/index", [
            "titulo"                => "Painel de Controle do Almoxarifado",
            "totalInsumos"          => $totalInsumos,
            "totalEstoque"          => $totalEstoque,
            "ultimasMovimentacoes"  => $ultimasMovimentacoes
        ]);
    }
}