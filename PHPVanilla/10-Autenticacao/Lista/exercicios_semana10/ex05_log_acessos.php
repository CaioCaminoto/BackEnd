<?php
declare(strict_types=1);
// Lista Semana 10 - Ex 5 - Auditoria de logins no PostgreSQL

require_once __DIR__ . "/src/ConexaoBanco.php";
require_once __DIR__ . "/src/UsuarioDAO.php";
require_once __DIR__ . "/src/AuthService.php";

const CONFIG_PATH = __DIR__ . "/config/database.ini";

AuthService::iniciarSessaoSegura();
$pdo = ConexaoBanco::obterConexao(CONFIG_PATH);

function e(string $texto): string {
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, "UTF-8");
}

//grava toda tentativa, dando certo ou nao
function registrarTentativa(PDO $pdo, string $email, bool $sucesso): void {
    $sql = "INSERT INTO auditoria_logins (email, ip, user_agent, sucesso)
            VALUES (:email, :ip, :agente, :sucesso)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(":email", $email);
    $stmt->bindValue(":ip", $_SERVER["REMOTE_ADDR"] ?? "desconhecido");
    $stmt->bindValue(":agente", substr($_SERVER["HTTP_USER_AGENT"] ?? "", 0, 255));
    $stmt->bindValue(":sucesso", $sucesso, PDO::PARAM_BOOL);
    $stmt->execute();
}

function ultimasTentativas(PDO $pdo, int $limite = 20): array {
    $stmt = $pdo->prepare("SELECT * FROM auditoria_logins ORDER BY data_hora DESC LIMIT :limite");
    $stmt->bindValue(":limite", $limite, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

$mensagem = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = strtolower(trim($_POST["email"] ?? ""));
    $usuario = (new UsuarioDAO($pdo))->buscarPorEmail($email);
    $sucesso = $usuario !== null && password_verify((string) ($_POST["senha"] ?? ""), $usuario["senha_hash"]);

    registrarTentativa($pdo, $email, $sucesso);
    if ($sucesso) {
        AuthService::autenticar($usuario);
    }
    $mensagem = $sucesso ? "Login realizado!" : "Credenciais inválidas.";
}

//so o admin ve o painel de auditoria
$ehAdmin = ($_SESSION["usuario_perfil"] ?? "") === "ADMIN";
$tentativas = $ehAdmin ? ultimasTentativas($pdo) : [];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Auditoria de Acessos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; margin-top: 20px; font-size: 0.9rem; }
        th, td { border: 1px solid #ccc; padding: 6px 10px; }
        th { background: #e9ecef; }
        .falha { background: #fde2e2; }
    </style>
</head>
<body>
    <h2>Login</h2>
    <?php if ($mensagem): ?>
        <p><?= e($mensagem) ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="E-mail" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <button type="submit">Entrar</button>
    </form>

    <?php if ($ehAdmin): ?>
        <h2>Painel do Administrador - Últimas tentativas de acesso</h2>
        <table>
            <tr><th>Data/Hora</th><th>E-mail</th><th>IP</th><th>Navegador</th><th>Resultado</th></tr>
            <?php foreach ($tentativas as $t): ?>
                <tr class="<?= $t["sucesso"] ? "" : "falha" ?>">
                    <td><?= e(date("d/m/Y H:i:s", strtotime($t["data_hora"]))) ?></td>
                    <td><?= e($t["email"]) ?></td>
                    <td><?= e($t["ip"]) ?></td>
                    <td><?= e($t["user_agent"] ?? "") ?></td>
                    <td><?= $t["sucesso"] ? "Sucesso" : "FALHA" ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
