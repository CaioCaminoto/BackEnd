<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

abstract class Controller {

    protected function renderizar(string $view, array $dados = []): void {
        extract($dados, EXTR_SKIP);
        $arquivoView = dirname(__DIR__) . "/Views/{$view}.php";
        if (!file_exists($arquivoView)) {
            throw new RuntimeException("A view não foi localizada: {$arquivoView}");
        }
        require dirname(__DIR__) . "/Views/layout/header.php";
        require $arquivoView;
        require dirname(__DIR__) . "/Views/layout/footer.php";
    }

    //ex02 - resposta em json pra API
    protected function renderizarJson(array $dados, int $status = 200): void {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($status);
        echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    protected function redirecionar(string $rota): void {
        header("Location: {$rota}");
        exit;
    }

    protected function obterCsrfToken(): string {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return (string) $_SESSION['csrf_token'];
    }

    protected function validarCsrfToken(?string $token): bool {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $sessaoToken = $_SESSION['csrf_token'] ?? '';
        return !empty($token) && hash_equals((string) $sessaoToken, (string) $token);
    }
}
