<?php
declare(strict_types=1);

//tira os pontos e o traço do cpf
function limparCPF(string $cpf): string {
    return str_replace([".", "-"], "", $cpf);
}

//cpf valido = 11 caracteres e so numero
function cpfValido(string $cpf): bool {
    return strlen($cpf) === 11 && is_numeric($cpf);
}

$cpfs = ["123.456.789-00", "123.456.78", "abc.def.ghi-jk"];

foreach ($cpfs as $cpf) {
    $cpfLimpo = limparCPF($cpf);
    $situacao = cpfValido($cpfLimpo) ? "válido" : "inválido";
    echo "$cpf -> $cpfLimpo ($situacao)<br>";
}
