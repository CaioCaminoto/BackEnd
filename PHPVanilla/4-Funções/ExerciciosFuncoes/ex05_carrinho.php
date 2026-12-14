<?php
declare(strict_types=1);

//soma preco x quantidade de cada produto
function calcularCarrinho(array $produtos): float {
    $total = 0;
    foreach ($produtos as $produto) {
        $total += $produto["preco"] * $produto["quantidade"];
    }
    return $total;
}

$produtos = [
    ["nome" => "Caderno", "preco" => 25.00, "quantidade" => 2],
    ["nome" => "Caneta", "preco" => 3.50, "quantidade" => 4]
];

echo "Total da compra: R$ " . number_format(calcularCarrinho($produtos), 2, ",", ".") . "<br>";
echo "Carrinho vazio: R$ " . number_format(calcularCarrinho([]), 2, ",", ".");
