<?php
declare(strict_types=1);
// Lista Semana 9 - Ex 1 - Gerenciador de ferramentas pelo terminal
// rodar com: php ex01_cli_ferramentas.php

require_once __DIR__ . "/src/ConexaoBanco.php";

const CONFIG_PATH = __DIR__ . "/config/database.ini";

function mostrarMenu(): void {
    echo PHP_EOL . "===== FERRAMENTAS =====" . PHP_EOL;
    echo "1 - Cadastrar nova ferramenta" . PHP_EOL;
    echo "2 - Listar ferramentas ativas" . PHP_EOL;
    echo "3 - Sair" . PHP_EOL;
}

function cadastrarFerramenta(PDO $pdo): void {
    $codigo = strtoupper(trim(readline("Código: ")));
    $nome = trim(readline("Nome: "));
    $setor = trim(readline("Setor: "));

    if ($codigo === "" || $nome === "" || $setor === "") {
        echo "Todos os campos são obrigatórios!" . PHP_EOL;
        return;
    }

    $sql = "INSERT INTO ferramentas (codigo, nome, setor) VALUES (:codigo, :nome, :setor)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([":codigo" => $codigo, ":nome" => $nome, ":setor" => $setor]);
    echo "Ferramenta cadastrada!" . PHP_EOL;
}

function listarFerramentas(PDO $pdo): void {
    $stmt = $pdo->prepare("SELECT codigo, nome, setor FROM ferramentas WHERE ativo = :ativo ORDER BY nome");
    $stmt->bindValue(":ativo", true, PDO::PARAM_BOOL);
    $stmt->execute();
    $ferramentas = $stmt->fetchAll();

    if (empty($ferramentas)) {
        echo "Nenhuma ferramenta cadastrada." . PHP_EOL;
        return;
    }
    foreach ($ferramentas as $f) {
        echo "[{$f['codigo']}] {$f['nome']} - {$f['setor']}" . PHP_EOL;
    }
}

try {
    $pdo = ConexaoBanco::obterConexao(CONFIG_PATH);
} catch (PDOException $e) {
    exit("Não foi possível conectar no banco." . PHP_EOL);
}

do {
    mostrarMenu();
    $opcao = trim(readline("Escolha: "));

    try {
        match ($opcao) {
            "1" => cadastrarFerramenta($pdo),
            "2" => listarFerramentas($pdo),
            "3" => print("Saindo..." . PHP_EOL),
            default => print("Opção inválida!" . PHP_EOL),
        };
    } catch (PDOException $e) {
        //geralmente é codigo repetido (UNIQUE)
        echo "Erro ao salvar, verifique se o código já existe." . PHP_EOL;
    }
} while ($opcao !== "3");
