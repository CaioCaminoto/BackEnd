<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\ConexaoBanco;
use App\Core\Logger;
use DomainException;
use PDO;
use Throwable;

final class Movimentacao {
    //criar o PDO
    private static function pdo(): PDO {
        $cfg = dirname(__DIR__, 2) . '/config/database.ini';
        return ConexaoBanco::obterConexao($cfg);
    }

    // Registrar uma Movimentacao (ENTRADA / SAIDA) dentro de uma transação
    public static function registrar(int $prodId, int $userId, string $tipo, int $qtd, string $motivo): void {
        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            $estoqueAtual = self::travarProduto($pdo, $prodId);
            if ($tipo === 'SAIDA') {
                self::validarSaldo($prodId, $estoqueAtual, $qtd);
            }
            self::atualizarEstoque($pdo, $prodId, $tipo, $qtd);
            self::inserirHistorico($pdo, $prodId, $userId, $tipo, $qtd, $motivo);
            $pdo->commit();
            Logger::info("Movimentação de estoque concluída com sucesso", [
                "produto_id" => $prodId, "usuario_id" => $userId, "tipo" => $tipo, "quantidade" => $qtd
            ]);
        } catch (Throwable $th) {
            $pdo->rollBack(); // desfaz tudo, o estoque volta como estava
            throw $th;
        }
    }

    // bloqueio pessimista: trava a linha do produto até o commit/rollback
    private static function travarProduto(PDO $pdo, int $prodId): int {
        $stmt = $pdo->prepare("SELECT estoque FROM produtos WHERE id = :id FOR UPDATE");
        $stmt->execute([':id' => $prodId]);
        $estoque = $stmt->fetchColumn();
        if ($estoque === false) {
            throw new DomainException("Produto não encontrado.");
        }
        return (int)$estoque;
    }

    //valida se tem saldo suficiente para a retirada
    private static function validarSaldo(int $prodId, int $estoqueAtual, int $qtd): void {
        if ($estoqueAtual < $qtd) {
            Logger::aviso("Tentativa de retirada rejeitada por saldo insuficiente", [
                'produto_id' => $prodId, 'estoque_atual' => $estoqueAtual, 'solicitado' => $qtd
            ]);
            throw new DomainException("Saldo insuficiente. Estoque atual: {$estoqueAtual} un.");
        }
    }

    //Atualizar Estoque
    private static function atualizarEstoque(PDO $pdo, int $prodId, string $tipo, int $qtd): void {
        $operacao = ($tipo === 'ENTRADA') ? '+' : '-'; //operador ternário (if/else encurtado)
        $sql = "UPDATE produtos SET estoque = estoque {$operacao} :qtd WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':qtd' => $qtd, ':id' => $prodId]);
    }

    //Gravar o registro da movimentação no histórico (trilha de auditoria)
    private static function inserirHistorico(PDO $pdo, int $prodId, int $userId, string $tipo, int $qtd, string $motivo): void {
        $sql = "INSERT INTO movimentacoes_estoque (produto_id, usuario_id, tipo, quantidade, motivo)
                VALUES (:prod, :usr, :tipo, :qtd, :motivo)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':prod'   => $prodId,
            ':usr'    => $userId,
            ':tipo'   => $tipo,
            ':qtd'    => $qtd,
            ':motivo' => trim($motivo)
        ]);
    }

    //listar as últimas movimentações
    public static function listarHistorico(int $limite = 20): array {
        $sql = "SELECT m.id, m.tipo, m.quantidade, m.motivo, m.criado_em,
                       p.nome AS produto_nome, u.nome AS usuario_nome
                FROM movimentacoes_estoque m
                JOIN produtos p ON p.id = m.produto_id
                JOIN usuarios u ON u.id = m.usuario_id
                ORDER BY m.criado_em DESC LIMIT :limite";
        $stmt = self::pdo()->prepare($sql);
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
