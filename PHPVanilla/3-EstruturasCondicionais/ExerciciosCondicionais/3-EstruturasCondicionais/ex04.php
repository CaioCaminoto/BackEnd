<?php
declare(strict_types=1);

$senhaSistema = "SenhaSegura123";
$cargoUsuario = "Gerente";
$senhaDigitada = "SenhaSegura123";

//parenteses no OU pra ele ser testado antes do E
if (($cargoUsuario === "Diretor" || $cargoUsuario === "Gerente") && $senhaDigitada === $senhaSistema) {
    echo "Acesso Liberado";
} else {
    echo "Acesso Negado";
}
