<?php
declare(strict_types=1);
// Lista Semana 8 - Ex 2 - Prova de fogo do Singleton

require_once __DIR__ . "/src/ConexaoBanco.php";

const ARQUIVO_CONFIG = __DIR__ . "/config/database.ini";

try {
    //chamando a conexão duas vezes
    $conexao1 = ConexaoBanco::obterConexao(ARQUIVO_CONFIG);
    $conexao2 = ConexaoBanco::obterConexao(ARQUIVO_CONFIG);

    echo "ID do objeto conexao1: " . spl_object_id($conexao1) . PHP_EOL;
    echo "ID do objeto conexao2: " . spl_object_id($conexao2) . PHP_EOL;

    //=== em objeto so da true se for o MESMO objeto na memoria
    if ($conexao1 === $conexao2) {
        echo "As duas variáveis apontam para a mesma conexão. Singleton funcionando!" . PHP_EOL;
    } else {
        echo "Foram criadas duas conexões diferentes, o Singleton falhou." . PHP_EOL;
    }
} catch (PDOException $e) {
    echo "Erro ao conectar no banco de dados." . PHP_EOL;
}
