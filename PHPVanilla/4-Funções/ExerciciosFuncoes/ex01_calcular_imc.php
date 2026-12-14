<?php
declare(strict_types=1);

//metodo para calcular o IMC
function calcularIMC(float $peso, float $altura): float {
    return $peso / ($altura * $altura);
}

echo "IMC 1: " . number_format(calcularIMC(70.0, 1.75), 2) . "<br>";
echo "IMC 2: " . number_format(calcularIMC(55.5, 1.62), 2) . "<br>";
echo "IMC 3: " . number_format(calcularIMC(98.0, 1.80), 2) . "<br>";
