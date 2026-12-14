<?php
declare(strict_types=1);
// Lista Semana 9 - Ex 2 - Vulnerável x Protegido (SQL Injection)
// rodar com: php ex02_auditoria_sqli.php

require_once __DIR__ . "/src/ConexaoBanco.php";

const CONFIG_PATH = __DIR__ . "/config/database.ini";

//JEITO ERRADO: concatena o texto do usuario direto no SQL
function buscarVulneravel(string $termo): void {
    $pdo = ConexaoBanco::obterConexao(CONFIG_PATH);
    $sql = "SELECT codigo_sku, descricao FROM pecas_industriais WHERE codigo_sku = '" . $termo . "'";
    echo "SQL executado: {$sql}" . PHP_EOL;

    $resultado = $pdo->query($sql)->fetchAll();
    echo "Registros retornados: " . count($resultado) . PHP_EOL;
    foreach ($resultado as $linha) {
        echo " - {$linha['codigo_sku']} | {$linha['descricao']}" . PHP_EOL;
    }
}

//JEITO CERTO: prepare + execute, o termo vai separado como valor
function buscarProtegido(string $termo): void {
    $pdo = ConexaoBanco::obterConexao(CONFIG_PATH);
    $stmt = $pdo->prepare("SELECT codigo_sku, descricao FROM pecas_industriais WHERE codigo_sku = :sku");
    $stmt->execute([":sku" => $termo]);

    $resultado = $stmt->fetchAll();
    echo "Registros retornados: " . count($resultado) . PHP_EOL;
    foreach ($resultado as $linha) {
        echo " - {$linha['codigo_sku']} | {$linha['descricao']}" . PHP_EOL;
    }
}

$ataque = "' OR '1'='1";

echo "===== BUSCA VULNERÁVEL =====" . PHP_EOL;
buscarVulneravel($ataque);
echo "-> o OR '1'='1' deixou o WHERE sempre verdadeiro e vazou a tabela toda!" . PHP_EOL . PHP_EOL;

echo "===== BUSCA PROTEGIDA =====" . PHP_EOL;
buscarProtegido($ataque);
echo "-> o banco procurou um SKU com esse texto literal, que nao existe, entao veio 0." . PHP_EOL;
