<?php
declare(strict_types=1);
// Lista Semana 8 - Ex 1 - Teste de conexão pelo terminal
// rodar com: php ex01_teste_cli.php

require_once __DIR__ . "/src/ConexaoBanco.php";

const ARQUIVO_CONFIG = __DIR__ . "/config/database.ini";

function mostrarConfig(string $caminho): void {
    $config = parse_ini_file($caminho, true)["database"] ?? [];
    echo "Host: " . ($config["db_host"] ?? "?") . PHP_EOL;
    echo "Porta: " . ($config["db_port"] ?? "?") . PHP_EOL;
    echo "Banco: " . ($config["db_name"] ?? "?") . PHP_EOL;
}

function testarConexao(): void {
    try {
        $pdo = ConexaoBanco::obterConexao(ARQUIVO_CONFIG);
        $versao = $pdo->query("SELECT version()")->fetchColumn();
        echo "[OK] Porta 5432 acessível e banco conectado!" . PHP_EOL;
        echo "Versão: " . $versao . PHP_EOL;
    } catch (PDOException $e) {
        //no terminal so o dev ve, mas mesmo assim mostro so uma mensagem limpa
        echo "[ERRO] Não foi possível conectar no PostgreSQL. Verifique se o serviço está ligado e a porta 5432." . PHP_EOL;
    } catch (RuntimeException $e) {
        echo "[ERRO] " . $e->getMessage() . PHP_EOL;
    }
}

echo "=== Diagnóstico de Conexão PostgreSQL ===" . PHP_EOL;

if (file_exists(ARQUIVO_CONFIG)) {
    mostrarConfig(ARQUIVO_CONFIG);
}

testarConexao();
