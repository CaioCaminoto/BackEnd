<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Guards\AuthGuard;
use App\Core\Logger;
use App\Models\Movimentacao;
use App\Models\Produto;
use DomainException;

final class MovimentacaoController extends Controller {

    //histórico completo das movimentações
    public function historico(): void {
        $this->renderizar("movimentacoes/historico", [
            "titulo"        => "Histórico de Movimentações",
            "movimentacoes" => Movimentacao::listarHistorico(50)
        ]);
    }

    //formulário de entrada / saída de um produto
    public function formulario(): void {
        $produto = Produto::buscarPorId((int)($_GET['produto_id'] ?? 0));
        if ($produto === null) {
            $this->redirecionar('/produtos');
        }
        $this->renderizar("movimentacoes/novo", [
            "titulo"    => "Movimentar Estoque",
            "produto"   => $produto,
            "csrfToken" => $this->obterCsrfToken()
        ]);
    }

    //salvar a movimentação (a transação fica no Model)
    public function salvar(): void {
        $prodId = (int)($_POST['produto_id'] ?? 0);
        if (!$this->validarCsrfToken($_POST['csrf_token'] ?? null)) {
            Logger::aviso("Movimentação bloqueada por token CSRF inválido", ['produto_id' => $prodId]);
            $this->voltarComErro($prodId, 'Sessão expirada. Tente novamente.');
            return;
        }
        $tipo   = strtoupper(trim($_POST['tipo'] ?? ''));
        $qtd    = (int)($_POST['quantidade'] ?? 0);
        $motivo = trim($_POST['motivo'] ?? '');

        if (!in_array($tipo, ['ENTRADA', 'SAIDA'], true) || $qtd <= 0 || $motivo === '') {
            $this->voltarComErro($prodId, 'Preencha tipo, quantidade (maior que zero) e motivo.');
            return;
        }
        try {
            Movimentacao::registrar($prodId, (int)AuthGuard::obterUsuarioId(), $tipo, $qtd, $motivo);
            $this->redirecionar('/movimentacoes');
        } catch (DomainException $e) {
            $this->voltarComErro($prodId, $e->getMessage());
        }
    }

    //renderiza o formulário de novo com a mensagem de erro
    private function voltarComErro(int $prodId, string $erro): void {
        $produto = Produto::buscarPorId($prodId);
        if ($produto === null) {
            $this->redirecionar('/produtos');
        }
        $this->renderizar("movimentacoes/novo", [
            "titulo"    => "Movimentar Estoque",
            "produto"   => $produto,
            "erro"      => $erro,
            "csrfToken" => $this->obterCsrfToken()
        ]);
    }
}
