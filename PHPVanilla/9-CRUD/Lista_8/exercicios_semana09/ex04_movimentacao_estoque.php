<?php
declare(strict_types=1);
// Lista Semana 9 - Ex 4 - Movimentação de estoque com transação

require_once __DIR__ . "/src/ConexaoBanco.php";
require_once __DIR__ . "/src/PecaDAO.php";

const CONFIG_PATH = __DIR__ . "/config/database.ini";

function e(string $texto): string {
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, "UTF-8");
}

$pecaDAO = new PecaDAO(ConexaoBanco::obterConexao(CONFIG_PATH));
$feedback = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $pecaId = (int) ($_POST["peca_id"] ?? 0);
    $quantidade = (int) ($_POST["quantidade"] ?? 0);
    $tipo = $_POST["tipo"] ?? "";

    if ($pecaId <= 0 || $quantidade <= 0 || !in_array($tipo, ["ENTRADA", "SAIDA"], true)) {
        $feedback = "Preencha os dados corretamente.";
    } elseif ($pecaDAO->registrarMovimentacao($pecaId, $quantidade, $tipo)) {
        $feedback = "Movimentação de {$tipo} registrada!";
    } else {
        $feedback = "Movimentação cancelada (rollback): estoque insuficiente.";
    }
}

$pecas = $pecaDAO->listarTodos();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Movimentação de Estoque</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; margin-top: 20px; }
        th, td { border-bottom: 1px solid #ddd; padding: 8px; }
    </style>
</head>
<body>
    <h2>Movimentação de Estoque</h2>

    <?php if ($feedback): ?>
        <p><strong><?= e($feedback) ?></strong></p>
    <?php endif; ?>

    <form method="POST">
        <select name="peca_id">
            <?php foreach ($pecas as $peca): ?>
                <option value="<?= (int) $peca["id"] ?>"><?= e($peca["codigo_sku"] . " - " . $peca["descricao"]) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="tipo">
            <option value="ENTRADA">Entrada</option>
            <option value="SAIDA">Saída</option>
        </select>
        <input type="number" name="quantidade" min="1" placeholder="Qtd">
        <button type="submit">Registrar</button>
    </form>

    <table>
        <tr><th>SKU</th><th>Descrição</th><th>Estoque</th></tr>
        <?php foreach ($pecas as $peca): ?>
            <tr>
                <td><?= e($peca["codigo_sku"]) ?></td>
                <td><?= e($peca["descricao"]) ?></td>
                <td><?= (int) $peca["quantidade"] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
