<?php
declare (strict_types=1);

class Usuario
{
    private string $nome;
    private int $idade;

    public function __construct(string $nome, int $idade)
    {
        $this->nome = $nome;
        $this->idade = $idade;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function ehMaior(): bool
    {
        return $this->idade >= 18;
    }
}

// Uso
/*$usuario = new Usuario("João", 20);

echo $usuario->getNome() . "\n";
echo $usuario->ehMaior() ? "Maior" : "Menor";
*/

//declare(strict_types=1);

abstract class Animal
{
    protected string $nome;

    public function __construct(string $nome)
    {
        $this->nome = $nome;
    }

    // Método que será sobrescrito (polimorfismo)
    abstract public function emitirSom(): string;

    public function getNome(): string
    {
        return $this->nome;
    }
}

class Mamifero extends Animal
{
    public function emitirSom(): string
    {
        return "Som genérico de mamífero";
    }
}

class Cachorro extends Mamifero
{
    public function emitirSom(): string
    {
        return "Latido";
    }
}

class Gato extends Mamifero
{
    public function emitirSom(): string
    {
        return "Miau";
    }
}

// Uso

$animais = [
    new Cachorro("Rex"),
    new Gato("Mimi"),
    new Mamifero("Genérico")
];

foreach ($animais as $animal) {
    echo $animal->getNome() . ": " . $animal->emitirSom() . "\n";
}


?>