<?php
declare(strict_types=1);
// Lista Semana 11 - Ex 4 - Tentando quebrar o encapsulamento
// rodar com: php ex04_teste_encapsulamento.php

require_once __DIR__ . "/src/carregar.php";

$titular = new Titular("Caio Correa", "123.456.789-00");
$conta = new ContaCorrente("0001", "1010-1", $titular, 1000.00);

//cada ataque é uma função, se ela lançar erro quer dizer que a POO barrou
$ataques = [
    "Alterar o saldo (protected) direto" => fn() => $conta->saldo = 999999,
    "Alterar o limite (private) direto" => fn() => $conta->limiteChequeEspecial = 100000,
    "Mudar o nome do titular (readonly)" => fn() => $titular->nome = "Hacker",
    "Instanciar a classe abstrata" => fn() => new ContaBancaria("0001", "0000-0", $titular, 0.0),
    "Depositar valor negativo" => fn() => $conta->depositar(-500.00),
];

$barrados = 0;

foreach ($ataques as $descricao => $ataque) {
    try {
        $ataque();
        echo "[FALHOU] {$descricao}: o sistema deixou passar!" . PHP_EOL;
    } catch (Throwable $erro) {
        $barrados++;
        echo "[BARRADO] {$descricao}" . PHP_EOL;
        echo "          " . get_class($erro) . ": " . $erro->getMessage() . PHP_EOL;
    }
}

$porcentagem = $barrados / count($ataques) * 100;
echo PHP_EOL . "Resultado: {$barrados} de " . count($ataques) . " violações barradas ({$porcentagem}%)" . PHP_EOL;
echo "Saldo continua: R$ " . number_format($conta->getSaldo(), 2, ",", ".") . PHP_EOL;
