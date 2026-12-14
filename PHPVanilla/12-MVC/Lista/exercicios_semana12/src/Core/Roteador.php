<?php
declare(strict_types=1);

namespace App\Core;

// Roteador da aula com parametro dinamico {id} (ex01) e middlewares (ex03)
final class Roteador {
    private array $rotas = [];
    private array $middlewares = [];

    public function registrar(string $metodo, string $uri, array $acao): void {
        $uriNormalizada = '/' . trim($uri, '/');
        $this->rotas[strtoupper($metodo)][$uriNormalizada] = $acao;
    }

    //tudo que for adicionado aqui roda antes de qualquer controller
    public function adicionarMiddleware(callable $middleware): void {
        $this->middlewares[] = $middleware;
    }

    public function despachar(string $metodo, string $uri): void {
        $uriLimpa = '/' . trim((string) parse_url($uri, PHP_URL_PATH), '/');
        $metodoHttp = strtoupper($metodo);

        foreach ($this->middlewares as $middleware) {
            $middleware($metodoHttp, $uri);
        }

        foreach ($this->rotas[$metodoHttp] ?? [] as $padrao => $acao) {
            $parametros = $this->compararRota($padrao, $uriLimpa);
            if ($parametros !== null) {
                [$classeController, $nomeMetodo] = $acao;
                (new $classeController())->$nomeMetodo(...$parametros);
                return;
            }
        }
        $this->responderNaoEncontrado();
    }

    //troca o {id} por uma regex e devolve os valores achados na url (ou null se nao bater)
    private function compararRota(string $padrao, string $uri): ?array {
        $regex = '#^' . preg_replace('#\{[a-zA-Z]+\}#', '([0-9]+)', $padrao) . '$#';
        if (!preg_match($regex, $uri, $encontrados)) {
            return null;
        }
        array_shift($encontrados);
        return array_map('intval', $encontrados);
    }

    private function responderNaoEncontrado(): void {
        http_response_code(404);
        echo "<h1 style='font-family:sans-serif;text-align:center;margin-top:50px;'>404 — Rota Não Encontrada</h1>";
    }
}
