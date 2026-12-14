<?php
declare(strict_types=1);
// Lista Semana 10 - Ex 2 - Inspetor do hash Argon2id

function e(string $texto): string {
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, "UTF-8");
}

//o hash vem assim: $argon2id$v=19$m=65536,t=4,p=1$SALT$HASH
//entao dando explode no $ cada parte fica numa posição
function decomporHash(string $hash): array {
    $partes = explode("$", $hash);
    return [
        "Algoritmo" => $partes[1] ?? "",
        "Versão" => $partes[2] ?? "",
        "Custo (memória, tempo, paralelismo)" => $partes[3] ?? "",
        "Salt (Base64)" => $partes[4] ?? "",
        "Hash final" => $partes[5] ?? ""
    ];
}

function explicarParte(string $parte): string {
    return match ($parte) {
        "Algoritmo" => "Qual algoritmo gerou o hash (argon2id ou 2y que é o bcrypt).",
        "Versão" => "Versão do algoritmo Argon2 (19 = 0x13, a versão atual).",
        "Custo (memória, tempo, paralelismo)" => "m = memória em KB (64MB), t = número de passadas, p = threads.",
        "Salt (Base64)" => "Texto aleatório gerado sozinho a cada hash, por isso a mesma senha nunca gera o mesmo hash.",
        "Hash final" => "O resultado da senha + salt passando pelo algoritmo.",
        default => ""
    };
}

$senha = $_POST["senha"] ?? "";
$hash = "";
$partes = [];

if ($senha !== "") {
    $algoritmo = defined("PASSWORD_ARGON2ID") ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT;
    $hash = password_hash($senha, $algoritmo);
    $partes = decomporHash($hash);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Inspetor de Hash</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        code { word-break: break-all; }
    </style>
</head>
<body>
    <h2>Inspetor Forense de Hash</h2>

    <form method="POST">
        <input type="password" name="senha" placeholder="Digite uma senha">
        <button type="submit">Gerar e Inspecionar</button>
    </form>

    <?php if ($hash): ?>
        <p>Hash completo:<br><code><?= e($hash) ?></code></p>
        <table>
            <tr><th>Bloco</th><th>Valor</th><th>O que significa</th></tr>
            <?php foreach ($partes as $nome => $valor): ?>
                <tr>
                    <td><?= e($nome) ?></td>
                    <td><code><?= e($valor) ?></code></td>
                    <td><?= e(explicarParte($nome)) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <p>Gere de novo com a mesma senha e repare que o salt e o hash mudam.</p>
    <?php endif; ?>
</body>
</html>
