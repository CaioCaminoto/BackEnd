<?php
declare(strict_types=1);
// Lista Semana 11 - Ex 3 - Extrato bancário

require_once __DIR__ . "/src/carregar.php";

function moeda(float $valor): string {
    return "R$ " . number_format($valor, 2, ",", ".");
}

$titular = new Titular("Caio Correa", "123.456.789-00");
$conta = new ContaPoupanca("0001", "2020-5", $titular, 500.00);

$conta->depositar(300.00);
$conta->sacar(150.00);
$conta->renderJuros(0.65);

//esse saque falha e mesmo assim aparece no extrato como nao realizado
try {
    $conta->sacar(10000.00);
} catch (SaldoInsuficienteException $e) {
}

$extrato = $conta->getExtrato();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Extrato</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px 14px; }
        th { background: #e9ecef; }
        .falha { color: #b91c1c; }
    </style>
</head>
<body>
    <h2>Extrato - <?= htmlspecialchars($titular->nome) ?> (Conta <?= htmlspecialchars($conta->numeroConta) ?>)</h2>
    <table>
        <tr><th>Data/Hora</th><th>Tipo</th><th>Valor</th><th>Situação</th></tr>
        <?php foreach ($extrato as $transacao): ?>
            <tr class="<?= $transacao->sucesso ? "" : "falha" ?>">
                <td><?= $transacao->dataHora->format("d/m/Y H:i:s") ?></td>
                <td><?= htmlspecialchars($transacao->tipo) ?></td>
                <td><?= moeda($transacao->valor) ?></td>
                <td><?= $transacao->sucesso ? "Realizada" : "Recusada" ?></td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <th colspan="2">Saldo consolidado</th>
            <th colspan="2"><?= moeda($conta->getSaldo()) ?></th>
        </tr>
    </table>
</body>
</html>
