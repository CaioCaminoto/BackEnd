<?php
declare(strict_types=1);

//tira os espaços, deixa tudo minusculo e a primeira letra maiuscula
function formatarNome(string $nome): string {
    return ucfirst(strtolower(trim($nome)));
}

echo formatarNome("   CAIO   ") . "<br>";
echo formatarNome("mARIANA") . "<br>";
echo formatarNome(" joao") . "<br>";
