<?php

$frutas = ["maçã", "banana", "laranja"];

echo $frutas[0] . "\n"; //maçã
foreach ($frutas as $fruta) {
    echo $fruta . "\n";
}

// Array associativo {dicionário}
echo "Array associativo\n\n";

$pessoa = [
    "nome" => "João",
    "idade" => "25"
];

echo $pessoa["nome"] . "\n";

foreach ($pessoa as $chave => $valor) {
    echo $chave . ": " . $valor . "\n";

}

// Array multidimensional

echo "Array multidimensional\n\n";

$usuarios = [
    ["nome" => "Ana", "Idade" => 20],
    ["nome" => "João", "Idade" => 25]
];

echo $usuarios[0]["nome"]; // Ana

// Objetos e Classes
echo "Objetos e Classes\n\n";

class Pessoa {
    public $nome;
    public $idade;
}

$p = new Pessoa();
$p -> nome = "Maria";
$p -> idade = 30;

echo $p->nome . "\n";

?>