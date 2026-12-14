<?php
declare(strict_types=1);
// Lista Semana 7 - Ex 1 - Mural de recados blindado

const ARQUIVO_MURAL = __DIR__ . "/mural.json";

//função de escape universal
function e(string $texto): string {
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, "UTF-8");
}

function carregarRecados(): array {
    if (!file_exists(ARQUIVO_MURAL)) {
        return [];
    }
    $conteudo = file_get_contents(ARQUIVO_MURAL);
    return json_decode($conteudo, true) ?? [];
}

function salvarRecado(string $nome, string $mensagem): void {
    $recados = carregarRecados();
    $recados[] = ["nome" => $nome, "mensagem" => $mensagem, "data" => date("d/m/Y H:i")];
    file_put_contents(ARQUIVO_MURAL, json_encode($recados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function validarRecado(string $nome, string $mensagem): array {
    $erros = [];
    if (mb_strlen($nome) < 3) {
        $erros[] = "O nome precisa ter no mínimo 3 caracteres.";
    }
    if (mb_strlen($mensagem) < 5) {
        $erros[] = "A mensagem precisa ter no mínimo 5 caracteres.";
    }
    return $erros;
}

$erros = [];
$nome = trim($_POST["nome"] ?? "");
$mensagem = trim($_POST["mensagem"] ?? "");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $erros = validarRecado($nome, $mensagem);
    if (empty($erros)) {
        //salva do jeito que veio, o escape é feito so na hora de mostrar
        salvarRecado($nome, $mensagem);
        $nome = "";
        $mensagem = "";
    }
}

$recados = carregarRecados();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Mural de Recados</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .erro { color: red; }
        .recado { border: 1px solid #ccc; padding: 10px; margin-bottom: 10px; border-radius: 5px; }
    </style>
</head>
<body>
    <h2>Mural de Recados</h2>

    <?php foreach ($erros as $erro): ?>
        <p class="erro"><?= e($erro) ?></p>
    <?php endforeach; ?>

    <form method="POST">
        <p>Nome: <input type="text" name="nome" value="<?= e($nome) ?>"></p>
        <p>Mensagem:<br><textarea name="mensagem" rows="4" cols="40"><?= e($mensagem) ?></textarea></p>
        <button type="submit">Publicar</button>
    </form>

    <hr>

    <?php foreach (array_reverse($recados) as $recado): ?>
        <div class="recado">
            <strong><?= e($recado["nome"]) ?></strong> - <small><?= e($recado["data"]) ?></small>
            <p><?= nl2br(e($recado["mensagem"])) ?></p>
        </div>
    <?php endforeach; ?>
</body>
</html>
