<?php
declare(strict_types=1);
// Lista Semana 7 - Ex 2 - Validador de links de portfolio

function e(string $texto): string {
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, "UTF-8");
}

//so aceita link valido e que comece com http ou https (bloqueia o javascript:)
function validarLink(string $url): bool {
    if (filter_var($url, FILTER_VALIDATE_URL) === false) {
        return false;
    }
    return str_starts_with($url, "http://") || str_starts_with($url, "https://");
}

$nome = trim($_POST["nome"] ?? "");
$link = trim($_POST["link"] ?? "");
$erro = "";
$linkValido = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (mb_strlen($nome) < 3) {
        $erro = "Digite um nome válido.";
    } elseif (!validarLink($link)) {
        $erro = "Link inválido! Use apenas endereços começando com http:// ou https://";
    } else {
        $linkValido = $link;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Portfólio</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .erro { color: red; }
        .sucesso { color: green; }
    </style>
</head>
<body>
    <h2>Cadastre seu Portfólio</h2>

    <?php if ($erro): ?>
        <p class="erro"><?= e($erro) ?></p>
    <?php endif; ?>

    <form method="POST">
        <p>Nome: <input type="text" name="nome" value="<?= e($nome) ?>"></p>
        <p>Link (GitHub/LinkedIn): <input type="text" name="link" value="<?= e($link) ?>" size="40"></p>
        <button type="submit">Cadastrar</button>
    </form>

    <?php if ($linkValido): ?>
        <p class="sucesso">Portfólio de <?= e($nome) ?> cadastrado!</p>
        <a href="<?= e($linkValido) ?>" target="_blank">Visitar Portfólio</a>
    <?php endif; ?>
</body>
</html>
