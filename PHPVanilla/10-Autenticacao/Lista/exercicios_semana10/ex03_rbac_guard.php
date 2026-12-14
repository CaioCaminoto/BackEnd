<?php
declare(strict_types=1);
// Lista Semana 10 - Ex 3 - Controle de acesso por perfil (RBAC)
// essa página faz o papel da relatorios_gerenciais.php (so ADMIN entra)

require_once __DIR__ . "/src/AuthService.php";

//quanto maior o numero mais permissão o perfil tem
const NIVEIS_PERFIL = ["OPERADOR" => 1, "ADMIN" => 2];

function exigirLogin(): void {
    AuthService::iniciarSessaoSegura();
    if (!isset($_SESSION["usuario_id"]) || AuthService::verificarExpiracao()) {
        header("Location: ../../SAAutenticacao/login.php?erro=restrito");
        exit;
    }
}

function mostrarAcessoNegado(): void {
    http_response_code(403);
    echo "<!DOCTYPE html><html lang='pt-BR'><head><meta charset='UTF-8'><title>Acesso negado</title></head>";
    echo "<body style='font-family: Arial; text-align: center; margin-top: 80px;'>";
    echo "<h1>🚫 403 - Acesso Negado</h1>";
    echo "<p>Seu perfil não tem permissão para acessar esta página.</p>";
    echo "<a href='../../SAAutenticacao/dashboard.php'>Voltar para o painel</a>";
    echo "</body></html>";
}

function verificarPermissao(string $perfilMinimo): void {
    exigirLogin();
    $perfilUsuario = $_SESSION["usuario_perfil"] ?? "OPERADOR";
    $nivelUsuario = NIVEIS_PERFIL[$perfilUsuario] ?? 0;
    $nivelExigido = NIVEIS_PERFIL[$perfilMinimo] ?? PHP_INT_MAX;

    if ($nivelUsuario < $nivelExigido) {
        mostrarAcessoNegado();
        exit;
    }
}

verificarPermissao("ADMIN");

$nome = htmlspecialchars($_SESSION["usuario_nome"] ?? "", ENT_QUOTES, "UTF-8");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatórios Gerenciais</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
    </style>
</head>
<body>
    <h2>📊 Relatórios Gerenciais</h2>
    <p>Bem-vindo, <?= $nome ?>. Área exclusiva para administradores.</p>
    <ul>
        <li>Consumo de peças do mês</li>
        <li>Custos de manutenção por setor</li>
        <li>Produtividade por turno</li>
    </ul>
</body>
</html>
