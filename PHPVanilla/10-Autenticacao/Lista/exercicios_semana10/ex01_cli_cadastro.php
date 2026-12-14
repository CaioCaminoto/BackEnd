<?php
declare(strict_types=1);
// Lista Semana 10 - Ex 1 - Cadastro seguro pelo terminal
// rodar com: php ex01_cli_cadastro.php

require_once __DIR__ . "/src/ConexaoBanco.php";
require_once __DIR__ . "/src/UsuarioDAO.php";

const CONFIG_PATH = __DIR__ . "/config/database.ini";

//retorna a lista do que falta na senha, se vier vazia a senha ta ok
function validarSenha(string $senha): array {
    $erros = [];
    if (strlen($senha) < 8) {
        $erros[] = "mínimo de 8 caracteres";
    }
    if (!preg_match("/[A-Z]/", $senha)) {
        $erros[] = "uma letra maiúscula";
    }
    if (!preg_match("/[a-z]/", $senha)) {
        $erros[] = "uma letra minúscula";
    }
    if (!preg_match("/[0-9]/", $senha)) {
        $erros[] = "um número";
    }
    if (!preg_match("/[^A-Za-z0-9]/", $senha)) {
        $erros[] = "um caractere especial";
    }
    return $erros;
}

function pedirSenha(): string {
    while (true) {
        $senha = readline("Senha: ");
        $faltando = validarSenha($senha);
        if (empty($faltando)) {
            return $senha;
        }
        echo "Senha fraca! Precisa ter: " . implode(", ", $faltando) . PHP_EOL;
    }
}

function pedirEmail(UsuarioDAO $dao): string {
    while (true) {
        $email = trim(readline("E-mail: "));
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            echo "E-mail inválido." . PHP_EOL;
        } elseif ($dao->emailExiste($email)) {
            echo "Esse e-mail já está cadastrado." . PHP_EOL;
        } else {
            return $email;
        }
    }
}

echo "=== Cadastro de Colaborador ===" . PHP_EOL;

try {
    $usuarioDAO = new UsuarioDAO(ConexaoBanco::obterConexao(CONFIG_PATH));
} catch (PDOException $e) {
    exit("Não foi possível conectar no banco." . PHP_EOL);
}

$nome = trim(readline("Nome: "));
$email = pedirEmail($usuarioDAO);
$senha = pedirSenha();
$perfil = strtoupper(trim(readline("Perfil (ADMIN/OPERADOR): ")));
$perfil = in_array($perfil, ["ADMIN", "OPERADOR"], true) ? $perfil : "OPERADOR";

//o UsuarioDAO ja faz o password_hash com ARGON2ID
if ($usuarioDAO->cadastrar($nome, $email, $senha, $perfil)) {
    echo "Colaborador {$nome} cadastrado como {$perfil}!" . PHP_EOL;
} else {
    echo "Erro ao cadastrar." . PHP_EOL;
}
