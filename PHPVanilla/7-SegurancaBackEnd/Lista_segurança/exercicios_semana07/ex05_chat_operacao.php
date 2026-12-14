<?php
declare(strict_types=1);
// Lista Semana 7 - Ex 5 - Chat do operador com o supervisor

const ARQUIVO_CHAT = __DIR__ . "/chat.json";
const LIMITE_CARACTERES = 250;

function e(string $texto): string {
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, "UTF-8");
}

function carregarMensagens(): array {
    if (!file_exists(ARQUIVO_CHAT)) {
        return [];
    }
    return json_decode(file_get_contents(ARQUIVO_CHAT), true) ?? [];
}

function salvarMensagem(string $autor, string $mensagem): void {
    $mensagens = carregarMensagens();
    $mensagens[] = ["autor" => $autor, "mensagem" => $mensagem, "hora" => date("H:i")];
    file_put_contents(ARQUIVO_CHAT, json_encode($mensagens, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$autores = ["Operador", "Supervisor"];
$autor = $_POST["autor"] ?? "Operador";
$mensagem = trim($_POST["mensagem"] ?? "");
$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!in_array($autor, $autores, true)) {
        $erro = "Autor inválido.";
    } elseif ($mensagem === "") {
        $erro = "Digite uma mensagem.";
    } elseif (mb_strlen($mensagem) > LIMITE_CARACTERES) {
        //mb_strlen conta o emoji como 1 caractere, o strlen contaria os bytes
        $erro = "A mensagem passou de " . LIMITE_CARACTERES . " caracteres.";
    } else {
        salvarMensagem($autor, $mensagem);
        $mensagem = "";
    }
}

$mensagens = carregarMensagens();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Chat da Operação</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .erro { color: red; }
        .msg { padding: 8px; margin-bottom: 8px; border-radius: 5px; background: #eee; }
        .Supervisor { background: #d6e9ff; }
    </style>
</head>
<body>
    <h2>Chat Operador x Supervisor</h2>

    <?php foreach ($mensagens as $msg): ?>
        <div class="msg <?= e($msg["autor"]) ?>">
            <strong><?= e($msg["autor"]) ?></strong> (<?= e($msg["hora"]) ?>):<br>
            <?php
            // a ordem certa é nl2br(e()): primeiro escapa e depois cria os <br>
            // se fizer e(nl2br()) os <br> que o nl2br criou viram &lt;br&gt; e aparecem
            // escritos na tela, e se fizer so nl2br sem o e() volta a ter brecha de XSS
            echo nl2br(e($msg["mensagem"]));
            ?>
        </div>
    <?php endforeach; ?>

    <?php if ($erro): ?>
        <p class="erro"><?= e($erro) ?></p>
    <?php endif; ?>

    <form method="POST">
        <select name="autor">
            <?php foreach ($autores as $opcao): ?>
                <option value="<?= e($opcao) ?>" <?= $opcao === $autor ? "selected" : "" ?>><?= e($opcao) ?></option>
            <?php endforeach; ?>
        </select>
        <br><br>
        <textarea name="mensagem" rows="3" cols="40" maxlength="250"><?= e($mensagem) ?></textarea>
        <br>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>
