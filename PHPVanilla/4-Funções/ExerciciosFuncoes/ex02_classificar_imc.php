<?php
declare(strict_types=1);

//metodo para classificar o IMC
function classificarIMC(float $imc): string {
    if ($imc < 18.5) {
        return "Abaixo do peso";
    } elseif ($imc < 25.0) {
        return "Peso normal";
    } elseif ($imc < 30.0) {
        return "Sobrepeso";
    } else {
        return "Obesidade";
    }
}

echo "17.2 - " . classificarIMC(17.2) . "<br>";
echo "22.9 - " . classificarIMC(22.9) . "<br>";
echo "27.0 - " . classificarIMC(27.0) . "<br>";
echo "30.0 - " . classificarIMC(30.0) . "<br>";
