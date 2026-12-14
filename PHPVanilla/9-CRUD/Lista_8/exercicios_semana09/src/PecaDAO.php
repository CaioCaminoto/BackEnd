<?php
declare(strict_types=1);

// DAO das peças com as melhorias da lista (paginação, movimentação e soft delete)

final class PecaDAO
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    //READ -> so as peças ativas (ex05)
    public function listarTodos(): array
    {
        $sql = "SELECT * FROM pecas_industriais WHERE ativo = TRUE ORDER BY id DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    //READ -> paginado (ex03)
    public function listarPaginado(int $limite, int $offset): array
    {
        $sql = "SELECT * FROM pecas_industriais WHERE ativo = TRUE
                ORDER BY id LIMIT :limite OFFSET :offset";
        $stmt = $this->pdo->prepare($sql);
        //tem que ser PARAM_INT se nao o postgres recebe '5' com aspas e da erro
        $stmt->bindValue(":limite", $limite, PDO::PARAM_INT);
        $stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contarAtivos(): int
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM pecas_industriais WHERE ativo = TRUE")->fetchColumn();
    }

    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM pecas_industriais WHERE id = :id");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    //ENTRADA ou SAIDA de estoque com transação (ex04)
    public function registrarMovimentacao(int $pecaId, int $quantidade, string $tipo): bool
    {
        try {
            $this->pdo->beginTransaction();
            $novaQuantidade = $this->calcularNovoSaldo($pecaId, $quantidade, $tipo);
            if ($novaQuantidade < 0) {
                //nao tem estoque suficiente, desfaz tudo
                $this->pdo->rollBack();
                return false;
            }
            $this->atualizarQuantidade($pecaId, $novaQuantidade);
            $this->gravarHistorico($pecaId, $quantidade, $tipo);
            $this->pdo->commit();
            return true;
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            return false;
        }
    }

    private function calcularNovoSaldo(int $pecaId, int $quantidade, string $tipo): int
    {
        //FOR UPDATE trava a linha enquanto a transação nao termina
        $stmt = $this->pdo->prepare("SELECT quantidade FROM pecas_industriais WHERE id = :id FOR UPDATE");
        $stmt->execute([":id" => $pecaId]);
        $atual = (int) $stmt->fetchColumn();
        return $tipo === "SAIDA" ? $atual - $quantidade : $atual + $quantidade;
    }

    private function atualizarQuantidade(int $pecaId, int $novaQuantidade): void
    {
        $stmt = $this->pdo->prepare("UPDATE pecas_industriais SET quantidade = :quantidade WHERE id = :id");
        $stmt->execute([":quantidade" => $novaQuantidade, ":id" => $pecaId]);
    }

    private function gravarHistorico(int $pecaId, int $quantidade, string $tipo): void
    {
        $sql = "INSERT INTO movimentacoes_estoque (peca_id, tipo, quantidade) VALUES (:peca, :tipo, :quantidade)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([":peca" => $pecaId, ":tipo" => $tipo, ":quantidade" => $quantidade]);
    }

    //DELETE logico, so marca como inativo (ex05)
    public function excluir(int $id): bool
    {
        $stmt = $this->pdo->prepare("UPDATE pecas_industriais SET ativo = FALSE WHERE id = :id");
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    //busca as excluidas, pra provar que continuam no banco
    public function listarExcluidos(): array
    {
        $sql = "SELECT * FROM pecas_industriais WHERE ativo = FALSE ORDER BY id";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
