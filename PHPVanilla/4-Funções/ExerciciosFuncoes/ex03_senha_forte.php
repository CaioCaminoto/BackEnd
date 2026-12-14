<?php
declare(strict_types=1);

//mais de 8 caracteres = senha forte
function senhaForte(string $senha): bool {
    return strlen($senha) > 8;
}

$senhas = ["12345678", "senhaSenai2026", ""];

foreach ($senhas as $senha) {
    if (senhaForte($senha)) {
        echo "'$senha' é uma senha forte<br>";
    } else {
        echo "'$senha' é uma senha fraca, use mais de 8 caracteres<br>";
    }
}
