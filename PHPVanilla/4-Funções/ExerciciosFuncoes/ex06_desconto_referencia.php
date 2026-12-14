<?php
declare(strict_types=1);

//com o & a função mexe na variavel original
function aplicarDesconto(float &$preco, float $porcentagem): void {
    $preco = $preco - ($preco * ($porcentagem / 100));
}

$precoProduto = 200.00;

echo "Antes: R$ " . number_format($precoProduto, 2, ",", ".") . "<br>";
aplicarDesconto($precoProduto, 15);
echo "Depois: R$ " . number_format($precoProduto, 2, ",", ".");
