<?php
declare(strict_types=1);

// DAO das ferramentas (ex01) - todo SQL da tabela ferramentas fica aqui

final class FerramentaDAO
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    //CREATE
    public function salvar(string $codigo, string $nome, string $setor): bool
    {
        $sql = "INSERT INTO ferramentas (codigo, nome, setor) VALUES (:codigo, :nome, :setor)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ":codigo" => strtoupper(trim($codigo)),
            ":nome"   => trim($nome),
            ":setor"  => trim($setor)
        ]);
    }

    //READ -> so as ativas
    public function listarAtivas(): array
    {
        $stmt = $this->pdo->prepare("SELECT codigo, nome, setor FROM ferramentas WHERE ativo = :ativo ORDER BY nome");
        $stmt->bindValue(":ativo", true, PDO::PARAM_BOOL);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
