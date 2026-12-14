<?php
declare(strict_types=1);
// Lista Semana 9 - Ex 5 - Exclusão lógica (soft delete)

require_once __DIR__ . "/src/ConexaoBanco.php";
require_once __DIR__ . "/src/PecaDAO.php";

const CONFIG_PATH = __DIR__ . "/config/database.ini";

function e(string $texto): string {
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, "UTF-8");
}

$pecaDAO = new PecaDAO(ConexaoBanco::obterConexao(CONFIG_PATH));
$feedback = "";

//exclusao vai por POST pra nao apagar so de acessar um link
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int) ($_POST["id"] ?? 0);
    if ($id > 0 && $pecaDAO->excluir($id)) {
        $feedback = "Peça removida da listagem (continua salva no banco).";
    }
}

$ativas = $pecaDAO->listarTodos();
$excluidas = $pecaDAO->listarExcluidos();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Soft Delete</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; margin-bottom: 30px; }
        th, td { border-bottom: 1px solid #ddd; padding: 8px; }
        .inativa { color: #999; }
    </style>
</head>
<body>
    <h2>Peças Ativas</h2>

    <?php if ($feedback): ?>
        <p><?= e($feedback) ?></p>
    <?php endif; ?>

    <table>
        <tr><th>SKU</th><th>Descrição</th><th></th></tr>
        <?php foreach ($ativas as $peca): ?>
            <tr>
                <td><?= e($peca["codigo_sku"]) ?></td>
                <td><?= e($peca["descricao"]) ?></td>
                <td>
                    <form method="POST" onsubmit="return confirm('Deseja excluir esta peça?')">
                        <input type="hidden" name="id" value="<?= (int) $peca["id"] ?>">
                        <button type="submit">Excluir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Auditoria - Peças Excluídas (ativo = FALSE)</h2>
    <table class="inativa">
        <tr><th>ID</th><th>SKU</th><th>Descrição</th></tr>
        <?php foreach ($excluidas as $peca): ?>
            <tr>
                <td><?= (int) $peca["id"] ?></td>
                <td><?= e($peca["codigo_sku"]) ?></td>
                <td><?= e($peca["descricao"]) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
