<?php
declare(strict_types=1);
// Lista Semana 11 - Ex 1 - Conta Salário
// rodar com: php ex01_conta_salario.php

require_once __DIR__ . "/src/carregar.php";

$titular = new Titular("Caio Correa", "123.456.789-00");
$outroTitular = new Titular("Mariana Souza", "987.654.321-00");

$salario = new ContaSalario("0001", "3030-1", $titular, "12.345.678/0001-90");
$corrente = new ContaCorrente("0001", "1010-1", $titular, 0.0);
$contaTerceiro = new ContaCorrente("0001", "2020-2", $outroTitular, 0.0);

//cada teste roda separado pra um erro nao parar os outros
$testes = [
    "Depósito do empregador (R$ 3000)" => fn() => $salario->depositarSalario(3000.00, "12.345.678/0001-90"),
    "Depósito de outro CNPJ" => fn() => $salario->depositarSalario(500.00, "99.999.999/0001-99"),
    "Depósito comum" => fn() => $salario->depositar(100.00),
    "1º saque (R$ 100) - grátis" => fn() => $salario->sacar(100.00),
    "2º saque (R$ 100) - grátis" => fn() => $salario->sacar(100.00),
    "3º saque (R$ 100) - taxa R$ 4,00" => fn() => $salario->sacar(100.00),
    "Transferência p/ conta do mesmo titular" => fn() => $salario->transferir(500.00, $corrente),
    "Transferência p/ terceiro" => fn() => $salario->transferir(500.00, $contaTerceiro),
];

foreach ($testes as $descricao => $operacao) {
    try {
        $operacao();
        echo "[OK] {$descricao}" . PHP_EOL;
    } catch (ContaException $e) {
        echo "[BLOQUEADO] {$descricao} -> " . $e->getMessage() . PHP_EOL;
    }
    echo "     Saldo conta salário: R$ " . number_format($salario->getSaldo(), 2, ",", ".") . PHP_EOL;
}
