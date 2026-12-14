<?php
declare(strict_types=1);

//procura pelo nome, se nao achar devolve null
function buscarCliente(array $clientes, string $nome): ?array {
    foreach ($clientes as $cliente) {
        if ($cliente["nome"] === $nome) {
            return $cliente;
        }
    }
    return null;
}

$clientes = [
    ["nome" => "Mariana", "cidade" => "Americana"],
    ["nome" => "Bruno", "cidade" => "Limeira"]
];

foreach (["Bruno", "Carlos"] as $nome) {
    $cliente = buscarCliente($clientes, $nome);

    if ($cliente === null) {
        echo "Cliente $nome não encontrado<br>";
    } else {
        echo "Encontrado: {$cliente['nome']} - {$cliente['cidade']}<br>";
    }
}
