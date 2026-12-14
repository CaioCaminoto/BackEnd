<?php
declare(strict_types=1);
// Lista Semana 11 - Ex 5 - Conta Investimento
// rodar com: php ex05_conta_investimento.php

require_once __DIR__ . "/src/carregar.php";

function moeda(float $valor): string {
    return "R$ " . number_format($valor, 2, ",", ".");
}

$titular = new Titular("Caio Correa", "123.456.789-00");
$corrente = new ContaCorrente("0001", "1010-1", $titular, 0.0);
$investimento = new ContaInvestimento("0001", "5050-9", $titular, 20000.00);

echo "Aplicado: " . moeda($investimento->getSaldo()) . PHP_EOL;
echo "Taxa de administração atual: " . ($investimento->taxaAdministracao() * 100) . "% ao ano" . PHP_EOL;

$investimento->renderJuros(10.0);
echo "Depois de render 10%: " . moeda($investimento->getSaldo()) . PHP_EOL;

$taxa = $investimento->cobrarTaxaAdministracao();
echo "Taxa de administração cobrada: " . moeda($taxa) . PHP_EOL . PHP_EOL;

//simulando o resgate em prazos diferentes pra ver o IR caindo
foreach ([10, 200, 400, 800] as $dias) {
    $ir = $investimento->aliquotaIR($dias) * 100;
    $iof = round($investimento->aliquotaIOF($dias) * 100, 1);
    echo "Resgate com {$dias} dias -> IR: {$ir}% | IOF: {$iof}%" . PHP_EOL;
}

$liquido = $investimento->resgatar(5000.00, $corrente, 200);
echo PHP_EOL . "Resgate de R$ 5.000,00 com 200 dias" . PHP_EOL;
echo "Valor líquido creditado na corrente: " . moeda($liquido) . PHP_EOL;
echo "Saldo da conta investimento: " . moeda($investimento->getSaldo()) . PHP_EOL;
echo "Saldo da conta corrente: " . moeda($corrente->getSaldo()) . PHP_EOL;
