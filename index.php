<?php
echo "Olá, mundo!";

// String
$nome = "João";

// Inteiro
$idade = 34;

// Booleano
$ativo = true;




// Classes
class Pessoa {
    public $nome;
    public $idade;

}

$pessoa = new Pessoa();
$pessoa -> nome =  "Maria";
$pessoa -> idade = 30;

// Mostrar os valores
echo "Nome (string): $nome\n";
echo "Idade (int): $idade\n";
echo "Ativo (bool): ".($ativo ? "true" : "false"). "\n"; // . é o caractere de concatenação de strings

echo "Pessoa (objeto):\n";
echo "Nome: " . $pessoa->nome ."\n";
echo "Idade:" . $pessoa->idade . "\n";


?>




