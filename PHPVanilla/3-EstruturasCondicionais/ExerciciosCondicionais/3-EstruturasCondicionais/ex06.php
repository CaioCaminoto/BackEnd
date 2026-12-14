<?php
declare(strict_types=1);

$diaSemana = "Quarta"; // Segunda, Terca, Quarta, Quinta, Sexta, Sabado, Domingo
$isEstudante = true;
$valorBase = 40.00;

//1. preço do dia
$precoDia = match($diaSemana){
    "Segunda", "Terca" => $valorBase * 0.8,
    "Quarta" => $valorBase * 0.5,
    default => $valorBase
};

//2. desconto de estudante em cima do que sobrou
if ($isEstudante){
    $precoDia = $precoDia * 0.5;
}

//3. valor final
echo "Preço do Ingresso: R$ " . number_format($precoDia, 2, ".", "");
