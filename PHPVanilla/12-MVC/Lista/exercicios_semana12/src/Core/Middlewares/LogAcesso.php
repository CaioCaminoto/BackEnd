<?php
declare(strict_types=1);

namespace App\Core\Middlewares;

// ex03 - grava cada requisição em logs/acessos.log antes de ir pro controller
final class LogAcesso {

    public static function registrar(string $metodo, string $uri): void {
        $pasta = dirname(__DIR__, 3) . '/logs';
        if (!is_dir($pasta)) {
            mkdir($pasta, 0755, true);
        }
        $linha = sprintf(
            "[%s] [IP: %s] %s %s%s",
            date('Y-m-d H:i:s'),
            $_SERVER['REMOTE_ADDR'] ?? 'CLI',
            $metodo,
            $uri,
            PHP_EOL
        );
        file_put_contents($pasta . '/acessos.log', $linha, FILE_APPEND | LOCK_EX);
    }
}
