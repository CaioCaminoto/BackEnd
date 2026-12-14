<?php
declare(strict_types=1);
// Lista Semana 7 - Ex 3 - Busca blindada (Reflected XSS)

function e(string $texto): string {
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, "UTF-8");
}

function buscarProdutos(string $termo): array {
    $produtos = ["Parafuso Sextavado", "Chave de Fenda", "Furadeira Industrial", "Rolamento 6205", "Correia Dentada"];
    if ($termo === "") {
        return $produtos;
    }
    return array_filter($produtos, fn($produto) => stripos($produto, $termo) !== false);
}

$busca = trim($_GET["q"] ?? "");
$resultado = buscarProdutos($busca);

// teste: "><script>alert('XSS')</script>
// como o e() usa ENT_QUOTES as aspas viram &quot; e o value nao fecha antes da hora
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Busca de Produtos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
    </style>
</head>
<body>
    <h2>Busca de Produtos</h2>

    <form method="GET">
        <input type="text" name="q" value="<?= e($busca) ?>">
        <button type="submit">Buscar</button>
    </form>

    <?php if ($busca !== ""): ?>
        <p>Você buscou por: <?= e($busca) ?></p>
    <?php endif; ?>

    <ul>
        <?php foreach ($resultado as $produto): ?>
            <li><?= e($produto) ?></li>
        <?php endforeach; ?>
    </ul>

    <?php if (empty($resultado)): ?>
        <p>Nenhum produto encontrado.</p>
    <?php endif; ?>
</body>
</html>
