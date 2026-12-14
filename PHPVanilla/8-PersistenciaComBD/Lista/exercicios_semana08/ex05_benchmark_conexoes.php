<?php
declare(strict_types=1);
// Lista Semana 8 - Ex 5 - Benchmark: new PDO toda hora x Singleton

require_once __DIR__ . "/src/ConexaoBanco.php";

const ARQUIVO_CONFIG = __DIR__ . "/config/database.ini";
const REPETICOES = 50;

function criarPdoNovo(): PDO {
    $cfg = parse_ini_file(ARQUIVO_CONFIG, true)["database"];
    $dsn = sprintf("%s:host=%s;port=%s;dbname=%s", $cfg["db_driver"], $cfg["db_host"], $cfg["db_port"], $cfg["db_name"]);
    return new PDO($dsn, $cfg["db_user"], $cfg["db_pass"], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
}

//abre uma conexão nova a cada volta do for
function medirSemSingleton(): array {
    $memoriaInicio = memory_get_usage();
    $inicio = microtime(true);
    for ($i = 0; $i < REPETICOES; $i++) {
        $pdo = criarPdoNovo();
        $pdo->query("SELECT 1");
    }
    return ["tempo" => microtime(true) - $inicio, "memoria" => memory_get_usage() - $memoriaInicio];
}

//reaproveita sempre a mesma conexão
function medirComSingleton(): array {
    $memoriaInicio = memory_get_usage();
    $inicio = microtime(true);
    for ($i = 0; $i < REPETICOES; $i++) {
        $pdo = ConexaoBanco::obterConexao(ARQUIVO_CONFIG);
        $pdo->query("SELECT 1");
    }
    return ["tempo" => microtime(true) - $inicio, "memoria" => memory_get_usage() - $memoriaInicio];
}

$erro = "";
try {
    $semSingleton = medirSemSingleton();
    $comSingleton = medirComSingleton();
} catch (PDOException $e) {
    $erro = "Não foi possível conectar no banco para fazer o teste.";
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Benchmark de Conexões</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 10px 20px; }
        th { background: #e9ecef; }
    </style>
</head>
<body>
    <h2>Benchmark: <?= REPETICOES ?> conexões</h2>

    <?php if ($erro): ?>
        <p style="color:red;"><?= htmlspecialchars($erro, ENT_QUOTES, "UTF-8") ?></p>
    <?php else: ?>
        <table>
            <tr>
                <th>Abordagem</th>
                <th>Tempo (ms)</th>
                <th>Memória (KB)</th>
            </tr>
            <tr>
                <td>new PDO() a cada vez</td>
                <td><?= number_format($semSingleton["tempo"] * 1000, 2, ",", ".") ?></td>
                <td><?= number_format($semSingleton["memoria"] / 1024, 2, ",", ".") ?></td>
            </tr>
            <tr>
                <td>Singleton (ConexaoBanco)</td>
                <td><?= number_format($comSingleton["tempo"] * 1000, 2, ",", ".") ?></td>
                <td><?= number_format($comSingleton["memoria"] / 1024, 2, ",", ".") ?></td>
            </tr>
        </table>
        <p>O Singleton abriu só 1 conexão no banco, enquanto o outro jeito abriu <?= REPETICOES ?>.</p>
    <?php endif; ?>
</body>
</html>
