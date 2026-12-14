<?php
declare(strict_types=1);
// Lista Semana 9 - Ex 3 - Catálogo paginado (5 por página)

require_once __DIR__ . "/src/ConexaoBanco.php";
require_once __DIR__ . "/src/PecaDAO.php";

const CONFIG_PATH = __DIR__ . "/config/database.ini";
const ITENS_POR_PAGINA = 5;

function e(string $texto): string {
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, "UTF-8");
}

$pecaDAO = new PecaDAO(ConexaoBanco::obterConexao(CONFIG_PATH));

$totalPaginas = max(1, (int) ceil($pecaDAO->contarAtivos() / ITENS_POR_PAGINA));

//pagina vem do GET, se vier algo estranho volta pra 1
$pagina = max(1, (int) ($_GET["p"] ?? 1));
$pagina = min($pagina, $totalPaginas);
$offset = ($pagina - 1) * ITENS_POR_PAGINA;

$pecas = $pecaDAO->listarPaginado(ITENS_POR_PAGINA, $offset);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Peças</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 100%; max-width: 800px; }
        th, td { border-bottom: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #e9ecef; }
        .paginacao a { margin-right: 8px; }
        .atual { font-weight: bold; }
    </style>
</head>
<body>
    <h2>Catálogo de Peças Industriais</h2>

    <table>
        <tr>
            <th>SKU</th>
            <th>Descrição</th>
            <th>Categoria</th>
            <th>Qtd</th>
            <th>Preço</th>
        </tr>
        <?php foreach ($pecas as $peca): ?>
            <tr>
                <td><?= e($peca["codigo_sku"]) ?></td>
                <td><?= e($peca["descricao"]) ?></td>
                <td><?= e($peca["categoria"]) ?></td>
                <td><?= (int) $peca["quantidade"] ?></td>
                <td>R$ <?= number_format((float) $peca["preco_unitario"], 2, ",", ".") ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p class="paginacao">
        <?php if ($pagina > 1): ?>
            <a href="?p=<?= $pagina - 1 ?>">&laquo; Anterior</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
            <a href="?p=<?= $i ?>" class="<?= $i === $pagina ? "atual" : "" ?>"><?= $i ?></a>
        <?php endfor; ?>

        <?php if ($pagina < $totalPaginas): ?>
            <a href="?p=<?= $pagina + 1 ?>">Próxima &raquo;</a>
        <?php endif; ?>
    </p>
</body>
</html>
