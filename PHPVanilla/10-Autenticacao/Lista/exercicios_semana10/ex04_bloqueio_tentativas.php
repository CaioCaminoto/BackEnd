<?php
declare(strict_types=1);
// Lista Semana 10 - Ex 4 - Bloqueio depois de 3 tentativas erradas

require_once __DIR__ . "/src/ConexaoBanco.php";
require_once __DIR__ . "/src/UsuarioDAO.php";
require_once __DIR__ . "/src/AuthService.php";

const CONFIG_PATH = __DIR__ . "/config/database.ini";
const MAX_TENTATIVAS = 3;
const TEMPO_BLOQUEIO = 60;

AuthService::iniciarSessaoSegura();

//quantos segundos ainda faltam de bloqueio (0 = liberado)
function segundosBloqueado(): int {
    $bloqueadoAte = $_SESSION["bloqueado_ate"] ?? 0;
    return max(0, $bloqueadoAte - time());
}

function registrarFalha(): void {
    $_SESSION["tentativas_login"] = ($_SESSION["tentativas_login"] ?? 0) + 1;
    if ($_SESSION["tentativas_login"] >= MAX_TENTATIVAS) {
        $_SESSION["bloqueado_ate"] = time() + TEMPO_BLOQUEIO;
        $_SESSION["tentativas_login"] = 0;
    }
}

function tentarLogin(string $email, string $senha): bool {
    $dao = new UsuarioDAO(ConexaoBanco::obterConexao(CONFIG_PATH));
    $usuario = $dao->buscarPorEmail($email);
    if ($usuario && password_verify($senha, $usuario["senha_hash"])) {
        $_SESSION["tentativas_login"] = 0;
        AuthService::autenticar($usuario);
        return true;
    }
    registrarFalha();
    return false;
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && segundosBloqueado() === 0) {
    $email = trim($_POST["email"] ?? "");
    $senha = (string) ($_POST["senha"] ?? "");
    if (tentarLogin($email, $senha)) {
        $mensagem = "Login realizado com sucesso!";
    } else {
        $restantes = MAX_TENTATIVAS - ($_SESSION["tentativas_login"] ?? 0);
        $mensagem = segundosBloqueado() > 0 ? "" : "Credenciais incorretas. Tentativas restantes: {$restantes}";
    }
}

$bloqueio = segundosBloqueado();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login com Bloqueio</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .bloqueado { color: #b91c1c; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Login</h2>

    <?php if ($mensagem): ?>
        <p><?= htmlspecialchars($mensagem, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>

    <?php if ($bloqueio > 0): ?>
        <p class="bloqueado">Muitas tentativas erradas! Tente de novo em <span id="contador"><?= $bloqueio ?></span> segundos.</p>
        <script>
            let segundos = <?= $bloqueio ?>;
            const timer = setInterval(() => {
                segundos--;
                document.getElementById("contador").textContent = segundos;
                if (segundos <= 0) {
                    clearInterval(timer);
                    location.reload();
                }
            }, 1000);
        </script>
    <?php else: ?>
        <form method="POST">
            <p>E-mail: <input type="email" name="email" required></p>
            <p>Senha: <input type="password" name="senha" required></p>
            <button type="submit">Entrar</button>
        </form>
    <?php endif; ?>
</body>
</html>
