<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\ConexaoBanco;
use PDO;
use PDOException;

final class Produto {

    private static function pdo(): PDO {
        return ConexaoBanco::obterConexao(dirname(__DIR__, 2) . '/config/database.ini');
    }

    public static function listarTodos(): array {
        $sql = "SELECT id, nome, categoria, preco, estoque FROM produtos ORDER BY nome ASC";
        return self::pdo()->query($sql)->fetchAll();
    }

    public static function buscarPorId(int $id): ?array {
        $stmt = self::pdo()->prepare("SELECT id, nome, categoria, preco, estoque, cadastrado_em FROM produtos WHERE id = :id LIMIT 1");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch() ?: null;
    }

    //ex05
    public static function buscarPorCategoria(string $categoria): array {
        $sql = "SELECT id, nome, categoria, preco, estoque FROM produtos WHERE categoria = :categoria ORDER BY nome ASC";
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute([':categoria' => $categoria]);
        return $stmt->fetchAll();
    }

    //pra montar o select de categorias
    public static function listarCategorias(): array {
        $sql = "SELECT DISTINCT categoria FROM produtos ORDER BY categoria";
        return self::pdo()->query($sql)->fetchAll(PDO::FETCH_COLUMN);
    }

    //ex04 - se o produto tiver movimentação o banco nao deixa apagar (ON DELETE RESTRICT)
    public static function excluir(int $id): bool {
        try {
            $stmt = self::pdo()->prepare("DELETE FROM produtos WHERE id = :id");
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }
}
