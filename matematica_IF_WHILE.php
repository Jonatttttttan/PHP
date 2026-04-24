<?php
echo "iniciando operações matemáticas\n";

$num1 = 89;
$num2 = 76;


// Operações Básicas
echo "Adição " . $num1 + $num2 . "\n";
echo "Subtração " . $num1 - $num2 . "\n";
echo "Multiplicação " . $num1 * $num2 . "\n";
echo "Divisão ". $num1 / $num2 . "\n";

echo "Operações Complexas\n";
// Operações complexas
$raiz_quadrada = sqrt(25);
echo "Raiz quadrada ". $raiz_quadrada . "\n";

$potencia = pow(2, 10);
echo "Potência " . $potencia . "\n";

echo "\n Operadores matemáticos\n";
// Operadores matemáticos
echo "\n" . (4 > 5) . "\n";
echo (4 < 5) . "\n";
echo (4 === 4) . "\n";
echo (4 != 2) . "\n";

// operador ternário
echo "\n Operador ternário\n";

$idade = 18;
echo ($idade >=18) ? "Maior de idade\n" : "Menor de idade\n";

echo "If e Else\n";
// IF e Else

$idade = 18;

if ($idade >= 18) {
    echo "Maior de idade\n";
} else {
    echo "Menor de idade\n";
}


echo "Estruturas de repetição\n";
// Estruturas de repetição

//while
echo "WHILE\n";
$i = 1;
while ($i < 5) {
    echo $i . "\n";
    $i++;
}

//for each
echo "FOR EACH\n";
$nomes = ["Ana", "João", "Maria"];

foreach ($nomes as $nome) {
    echo $nome . "\n";
}


?>