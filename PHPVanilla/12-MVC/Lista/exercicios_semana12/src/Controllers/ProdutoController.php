<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Produto;

final class ProdutoController extends Controller {

    //lista com filtro de categoria (ex05)
    public function listar(): void {
        $categoria = trim($_GET['categoria'] ?? '');
        $produtos = $categoria !== '' ? Produto::buscarPorCategoria($categoria) : Produto::listarTodos();

        $this->renderizar('produtos/listar', [
            'titulo' => 'Catálogo de Insumos',
            'produtos' => $produtos,
            'categorias' => Produto::listarCategorias(),
            'categoriaAtual' => $categoria,
            'csrfToken' => $this->obterCsrfToken(),
            'mensagem' => $_GET['msg'] ?? ''
        ]);
    }

    //GET /produtos/{id} (ex01)
    public function detalhar(int $id): void {
        $produto = Produto::buscarPorId($id);
        if ($produto === null) {
            http_response_code(404);
            $this->renderizar('produtos/nao_encontrado', ['titulo' => 'Produto não encontrado', 'id' => $id]);
            return;
        }
        $this->renderizar('produtos/detalhe', ['titulo' => $produto['nome'], 'produto' => $produto]);
    }

    //GET /api/produtos (ex02)
    public function apiListar(): void {
        $produtos = Produto::listarTodos();
        $this->renderizarJson(['total' => count($produtos), 'produtos' => $produtos]);
    }

    //POST /produtos/excluir (ex04)
    public function excluir(): void {
        if (!$this->validarCsrfToken($_POST['csrf_token'] ?? null)) {
            $this->redirecionar('/produtos?msg=' . urlencode('Falha CSRF'));
        }
        $id = (int) ($_POST['id'] ?? 0);
        $excluiu = $id > 0 && Produto::excluir($id);
        $msg = $excluiu ? 'Produto excluído' : 'Não foi possível excluir (produto com movimentações)';
        $this->redirecionar('/produtos?msg=' . urlencode($msg));
    }
}
