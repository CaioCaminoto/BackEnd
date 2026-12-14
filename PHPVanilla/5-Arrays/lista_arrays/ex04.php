<?php
declare(strict_types=1);

$filmes = [
    ["titulo" => "Matrix", "genero" => "Ficção", "classificacao_idade" => 16],
    ["titulo" => "Shrek", "genero" => "Animação", "classificacao_idade" => 0],
    ["titulo" => "Deadpool", "genero" => "Ação", "classificacao_idade" => 18],
    ["titulo" => "Procurando Nemo", "genero" => "Animação", "classificacao_idade" => 0],
    ["titulo" => "Vingadores", "genero" => "Ação", "classificacao_idade" => 12]
];

//arrow function no lugar do if, so passa quem for ate 12 anos
$filmesInfantis = array_filter($filmes, fn($filme) => $filme["classificacao_idade"] <= 12);

echo "<h2>Filmes para crianças</h2>";

foreach ($filmesInfantis as $filme) {
    echo $filme["titulo"] . " - " . $filme["genero"] . " (" . $filme["classificacao_idade"] . " anos)<br>";
}
