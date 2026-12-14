<?php
declare(strict_types=1);
// Lista Semana 7 - Ex 4 - Cadastro de colaboradores

function e(string $texto): string {
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, "UTF-8");
}

//limpa espaços e tira tags html
function sanitizarTexto(string $dado): string {
    return trim(strip_tags($dado));
}

function validarColaborador(array $dados): array {
    $erros = [];
    if (mb_strlen($dados["nome"]) < 3) {
        $erros[] = "Nome deve ter no mínimo 3 caracteres.";
    }
    if (filter_var($dados["email"], FILTER_VALIDATE_EMAIL) === false) {
        $erros[] = "E-mail inválido.";
    }
    if (filter_var($dados["matricula"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]) === false) {
        $erros[] = "Matrícula deve ser um número inteiro positivo.";
    }
    if (filter_var($dados["salario"], FILTER_VALIDATE_FLOAT) === false || (float) $dados["salario"] <= 0) {
        $erros[] = "Salário deve ser um valor numérico maior que zero.";
    }
    return $erros;
}

$dados = [
    "nome" => sanitizarTexto($_POST["nome"] ?? ""),
    "email" => sanitizarTexto($_POST["email"] ?? ""),
    "matricula" => sanitizarTexto($_POST["matricula"] ?? ""),
    "salario" => sanitizarTexto($_POST["salario"] ?? "")
];
$erros = [];
$cadastrado = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $erros = validarColaborador($dados);
    $cadastrado = empty($erros);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Colaborador</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .erro { color: red; }
        .sucesso { background: #d4edda; padding: 15px; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
    <h2>Cadastro de Colaborador</h2>

    <?php if (!empty($erros)): ?>
        <ul class="erro">
            <?php foreach ($erros as $erro): ?>
                <li><?= e($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($cadastrado): ?>
        <div class="sucesso">
            <p>Colaborador cadastrado com sucesso!</p>
            <p>Nome: <?= e($dados["nome"]) ?></p>
            <p>E-mail: <?= e($dados["email"]) ?></p>
            <p>Matrícula: <?= e($dados["matricula"]) ?></p>
            <p>Salário: R$ <?= e(number_format((float) $dados["salario"], 2, ",", ".")) ?></p>
        </div>
    <?php endif; ?>

    <form method="POST">
        <p>Nome: <input type="text" name="nome" value="<?= e($dados["nome"]) ?>"></p>
        <p>E-mail: <input type="text" name="email" value="<?= e($dados["email"]) ?>"></p>
        <p>Matrícula: <input type="text" name="matricula" value="<?= e($dados["matricula"]) ?>"></p>
        <p>Salário: <input type="text" name="salario" value="<?= e($dados["salario"]) ?>"></p>
        <button type="submit">Cadastrar</button>
    </form>
</body>
</html>
