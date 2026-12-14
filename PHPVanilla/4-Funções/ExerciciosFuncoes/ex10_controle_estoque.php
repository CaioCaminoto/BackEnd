<?php
declare(strict_types=1);

//retira do estoque original usando referencia
function retirarEstoque(array &$produto, int $quantidade): bool {
    if ($quantidade <= 0 || $quantidade > $produto["estoque"]) {
        return false;
    }
    $produto["estoque"] -= $quantidade;
    return true;
}

$produto = ["nome" => "Parafuso", "estoque" => 10];

//retirada permitida
if (retirarEstoque($produto, 4)) {
    echo "Retirada de 4 feita. Estoque: {$produto['estoque']}<br>";
}

//retirada recusada
if (!retirarEstoque($produto, 50)) {
    echo "Retirada de 50 recusada. Estoque continua: {$produto['estoque']}<br>";
}
