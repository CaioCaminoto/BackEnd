<?php
declare(strict_types=1);
// Lista Semana 8 - Ex 4 - Log com níveis de severidade

require_once __DIR__ . "/src/ConexaoBanco.php";

const ARQUIVO_CONFIG = __DIR__ . "/config/database.ini";
const ARQUIVO_LOG = __DIR__ . "/logs/sistema.log";
const NIVEIS = ["INFO", "WARNING", "ERROR"];

function registrarLog(string $nivel, string $mensagem): void {
    $nivel = strtoupper($nivel);
    if (!in_array($nivel, NIVEIS, true)) {
        $nivel = "WARNING";
    }
    $pasta = dirname(ARQUIVO_LOG);
    if (!is_dir($pasta)) {
        mkdir($pasta, 0755, true);
    }
    //formato: [DATA_HORA] [NIVEL] Mensagem
    $linha = sprintf("[%s] [%s] %s%s", date("Y-m-d H:i:s"), $nivel, $mensagem, PHP_EOL);
    file_put_contents(ARQUIVO_LOG, $linha, FILE_APPEND);
}

//passando ?falha=1 na url (ou "falha" no terminal) simula um config errado
$simularFalha = isset($_GET["falha"]) || in_array("falha", $argv ?? [], true);
$caminhoConfig = $simularFalha ? __DIR__ . "/config/nao_existe.ini" : ARQUIVO_CONFIG;

try {
    ConexaoBanco::obterConexao($caminhoConfig);
    registrarLog("INFO", "Conexão com o PostgreSQL realizada com sucesso.");
    echo "Conectado! Registro INFO gravado no log." . PHP_EOL;
} catch (PDOException | RuntimeException $e) {
    //o erro tecnico vai so pro log
    registrarLog("ERROR", "Falha na conexão: " . $e->getMessage());
    echo "Não foi possível conectar. Tente novamente mais tarde." . PHP_EOL;
}
