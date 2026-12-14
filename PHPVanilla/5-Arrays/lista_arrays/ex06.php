<?php
declare(strict_types=1);

$extrato = [
    ["data" => "2026-09-01", "descricao" => "Salário", "tipo" => "Entrada", "valor" => 4000.00],
    ["data" => "2026-09-02", "descricao" => "Supermercado", "tipo" => "Saida", "valor" => 450.50],
    ["data" => "2026-09-05", "descricao" => "Pix João", "tipo" => "Entrada", "valor" => 200.00],
    ["data" => "2026-09-10", "descricao" => "Conta de Luz", "tipo" => "Saida", "valor" => 120.00],
    ["data" => "2026-09-12", "descricao" => "Cinema", "tipo" => "Saida", "valor" => 65.00]
];

$totalEntradas = 0;
$totalSaidas = 0;

foreach ($extrato as $transacao) {
    if ($transacao["tipo"] === "Entrada") {
        $totalEntradas += $transacao["valor"];
    } else {
        $totalSaidas += $transacao["valor"];
    }
}

$saldoAtual = $totalEntradas - $totalSaidas;
$corSaldo = ($saldoAtual < 0) ? "red" : "green";

//saidas acima de 100 reais
$gastosAltos = array_filter($extrato, fn($t) => $t["tipo"] === "Saida" && $t["valor"] > 100);
?>

<div style="display: flex; gap: 15px; font-family: Arial;">
    <div style="border: 1px solid #ccc; padding: 15px; border-radius: 8px;">
        <p>Entradas</p>
        <h3><?php echo "R$ " . number_format($totalEntradas, 2, ",", "."); ?></h3>
    </div>
    <div style="border: 1px solid #ccc; padding: 15px; border-radius: 8px;">
        <p>Saídas</p>
        <h3><?php echo "R$ " . number_format($totalSaidas, 2, ",", "."); ?></h3>
    </div>
    <div style="border: 1px solid #ccc; padding: 15px; border-radius: 8px;">
        <p>Saldo Atual</p>
        <h3 style="color: <?php echo $corSaldo; ?>;"><?php echo "R$ " . number_format($saldoAtual, 2, ",", "."); ?></h3>
    </div>
</div>

<h2>Extrato</h2>
<table border="1" cellpadding="8" style="border-collapse: collapse;">
    <tr>
        <th>Data</th>
        <th>Descrição</th>
        <th>Tipo</th>
        <th>Valor</th>
    </tr>
    <?php foreach ($extrato as $transacao): ?>
        <tr>
            <td><?php echo date("d/m/Y", strtotime($transacao["data"])); ?></td>
            <td><?php echo $transacao["descricao"]; ?></td>
            <td><?php echo $transacao["tipo"]; ?></td>
            <td><?php echo "R$ " . number_format($transacao["valor"], 2, ",", "."); ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h2>Atenção: Gastos Altos do Mês</h2>
<table border="1" cellpadding="8" style="border-collapse: collapse;">
    <tr>
        <th>Descrição</th>
        <th>Valor</th>
    </tr>
    <?php foreach ($gastosAltos as $gasto): ?>
        <tr>
            <td><?php echo $gasto["descricao"]; ?></td>
            <td><?php echo "R$ " . number_format($gasto["valor"], 2, ",", "."); ?></td>
        </tr>
    <?php endforeach; ?>
</table>
