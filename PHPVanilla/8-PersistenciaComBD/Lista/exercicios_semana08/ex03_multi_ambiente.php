<?php
declare(strict_types=1);
// Lista Semana 8 - Ex 3 - Alternador de ambientes (development / testing)
// uso: php ex03_multi_ambiente.php testing

const ARQUIVO_CONFIG = __DIR__ . "/config/database.ini";

//carrega so a seção do ambiente pedido no .ini
function carregarAmbiente(string $ambiente): array {
    $config = parse_ini_file(ARQUIVO_CONFIG, true);
    if ($config === false || !isset($config[$ambiente])) {
        throw new RuntimeException("Ambiente '{$ambiente}' não encontrado no arquivo de configuração.");
    }
    return $config[$ambiente];
}

function conectarAmbiente(array $cfg): PDO {
    $dsn = sprintf("%s:host=%s;port=%s;dbname=%s", $cfg["db_driver"], $cfg["db_host"], $cfg["db_port"], $cfg["db_name"]);
    $opcoes = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::ATTR_TIMEOUT            => 5
    ];
    return new PDO($dsn, $cfg["db_user"], $cfg["db_pass"], $opcoes);
}

//pega o ambiente pelo terminal ou pela url, se nao passar nada usa development
$ambiente = $argv[1] ?? $_GET["ambiente"] ?? "development";

try {
    $cfg = carregarAmbiente($ambiente);
    $pdo = conectarAmbiente($cfg);
    $banco = $pdo->query("SELECT current_database()")->fetchColumn();
    echo "Ambiente: {$ambiente}" . PHP_EOL;
    echo "Conectado no banco: {$banco}" . PHP_EOL;
} catch (PDOException $e) {
    //PDOException tem que vir antes, porque ela é filha da RuntimeException
    echo "Falha ao conectar no banco do ambiente {$ambiente}." . PHP_EOL;
} catch (RuntimeException $e) {
    echo $e->getMessage() . PHP_EOL;
}
