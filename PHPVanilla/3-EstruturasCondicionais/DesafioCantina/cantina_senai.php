<?php
declare(strict_types=1);

// DESAFIO FINAL - Sistema de Pedidos da Cantina SENAI
// rodar no terminal: php cantina_senai.php 1   (o numero escolhe o cenario de teste)

// produtos da cantina (id => dados)
$produtos = [
    1 => ["nome" => "Coxinha",   "preco" => 6.00,  "estoque" => 10],
    2 => ["nome" => "Suco",      "preco" => 5.00,  "estoque" => 8],
    3 => ["nome" => "Sanduíche", "preco" => 12.00, "estoque" => 5],
    4 => ["nome" => "Bolo",      "preco" => 7.50,  "estoque" => 6],
];

$pedido = [];
$opcao = 0;

// como nao tem teclado no exercicio, as escolhas do usuario ficam simuladas aqui
$cenarios = [
    1 => [1, 2, 1, 3, 2, 3, 2, 3, 4, 1],       // compra normal pagando no pix
    2 => [7, 2, 9, 2, 2, 2, 3, 4, 5],          // opcao invalida, produto que nao existe e pagamento invalido
    3 => [2, 3, 10, 0, 2, 3, 4, 3],            // estoque insuficiente e quantidade zero
    4 => [3, 0],                               // resumo com pedido vazio e sair
];
$cenario = (int)($argv[1] ?? 1);
$entradas = $cenarios[$cenario] ?? $cenarios[1];

// pega a proxima escolha simulada (se acabar, vira 0 = sair)
function proximaEntrada(array &$entradas): int {
    $valor = array_shift($entradas);
    return $valor ?? 0;
}

echo "===== CANTINA SENAI - CENÁRIO {$cenario} =====" . PHP_EOL;

do {
    echo PHP_EOL . "1-Listar | 2-Adicionar | 3-Resumo | 4-Finalizar | 0-Sair" . PHP_EOL;
    $opcao = proximaEntrada($entradas);
    echo "Opção escolhida: {$opcao}" . PHP_EOL;

    $acao = match ($opcao) {
        1 => "listar",
        2 => "adicionar",
        3 => "resumo",
        4 => "finalizar",
        0 => "sair",
        default => "invalida",
    };

    if ($acao === "invalida") {
        echo "Opção inválida! Tente de novo." . PHP_EOL;
        continue;
    }

    if ($acao === "sair") {
        echo "Saindo sem finalizar o pedido. Até mais!" . PHP_EOL;
        break;
    }

    if ($acao === "listar") {
        foreach ($produtos as $id => $p) {
            echo "{$id} - {$p['nome']} | R$ " . number_format($p["preco"], 2, ",", ".") . " | estoque: {$p['estoque']}" . PHP_EOL;
        }
    } elseif ($acao === "adicionar") {
        $id = proximaEntrada($entradas);
        echo "Produto escolhido: {$id}" . PHP_EOL;

        if (!isset($produtos[$id])) {
            echo "Produto não existe!" . PHP_EOL;
            continue;
        }
        if ($produtos[$id]["estoque"] === 0) {
            echo "{$produtos[$id]['nome']} está sem estoque." . PHP_EOL;
            continue;
        }

        // pede a quantidade de novo enquanto for invalida (maximo 3 tentativas)
        $qtd = proximaEntrada($entradas);
        $tentativas = 1;
        while (($qtd <= 0 || $qtd > $produtos[$id]["estoque"]) && $tentativas < 3) {
            echo "Quantidade {$qtd} inválida! Estoque disponível: {$produtos[$id]['estoque']}. Digite de novo." . PHP_EOL;
            $qtd = proximaEntrada($entradas);
            $tentativas++;
        }
        if ($qtd <= 0 || $qtd > $produtos[$id]["estoque"]) {
            echo "Muitas tentativas, item não adicionado." . PHP_EOL;
            continue;
        }

        $produtos[$id]["estoque"] -= $qtd;
        $pedido[] = ["nome" => $produtos[$id]["nome"], "preco" => $produtos[$id]["preco"], "qtd" => $qtd];
        echo "Adicionado: {$qtd}x {$produtos[$id]['nome']}" . PHP_EOL;
    } elseif ($acao === "resumo") {
        if (empty($pedido)) {
            echo "Seu pedido está vazio." . PHP_EOL;
            continue;
        }
        foreach ($pedido as $item) {
            $subtotal = $item["preco"] * $item["qtd"];
            echo "{$item['qtd']}x {$item['nome']} = R$ " . number_format($subtotal, 2, ",", ".") . PHP_EOL;
        }
        $total = 0.0;
        for ($i = 0; $i < count($pedido); $i++) {
            $total += $pedido[$i]["preco"] * $pedido[$i]["qtd"];
        }
        echo "Total parcial: R$ " . number_format($total, 2, ",", ".") . PHP_EOL;
    } else {
        // finalizar
        if (empty($pedido)) {
            echo "Não dá pra finalizar um pedido vazio." . PHP_EOL;
            continue;
        }
        $total = 0.0;
        for ($i = 0; $i < count($pedido); $i++) {
            $total += $pedido[$i]["preco"] * $pedido[$i]["qtd"];
        }

        echo "Forma de pagamento: 1-Pix (5% off) | 2-Cartão | 3-Dinheiro (3% off)" . PHP_EOL;
        $pagamento = proximaEntrada($entradas);

        $fator = match ($pagamento) {
            1 => 0.95,
            2 => 1.00,
            3 => 0.97,
            default => null,
        };

        if ($fator === null) {
            echo "Pagamento inválido! Pedido não finalizado." . PHP_EOL;
            break;
        }

        echo "Total: R$ " . number_format($total, 2, ",", ".") . PHP_EOL;
        echo "Total a pagar: R$ " . number_format($total * $fator, 2, ",", ".") . PHP_EOL;
        echo "Pedido finalizado. Bom apetite!" . PHP_EOL;
        break;
    }
} while ($opcao !== 4 && $opcao !== 0);
