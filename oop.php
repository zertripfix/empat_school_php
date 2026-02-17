<?php

// 2.10 Interface
interface NoiseMaker
{
    public function makeNoise();
}

// 2.11 Trait
trait CanFly
{
    public function fly(): string
    {
        return "I can fly!";
    }
}

// 2.1 Class
class Animal implements NoiseMaker
{
    // 2.2 Properties public, private, protected
    public string $name;
    private int $age;
    protected string $species;

    // 2.5 Constructor
    public function __construct(string $name, int $age, string $species)
    {
        $this->name = $name;
        $this->age = $age;
        $this->species = $species;
    }

    // 2.7 Methods
    public function makeNoise(): string
    {
        return "I'm making a noise";
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getAge(): int
    {
        return $this->age;
    }
    public function getSpecies(): string
    {
        return $this->species;
    }

    // 2.9 Magic methods
    public function __toString(): string
    {
        return "Animal: $this->name, Age: $this->age, Species: $this->species";
    }
}

// 2.3 Inheritance
class Tiger extends Animal
{

    public function __construct(string $name, int $age, string $species)
    {
        // 2.6 Parent constructor call
        parent::__construct($name, $age, $species);
    }


    public function makeNoise(): string
    {
        return "Roar!";
    }

    public function sleepInABox(): string
    {
        return "Zzz... I'm sleeping in a box!";
    }
}

class Parrot extends Animal
{
    use CanFly;

    public function __construct(string $name, int $age, string $species)
    {
        parent::__construct($name, $age, $species);
    }

    public function makeNoise(): string
    {
        return "Cow! I'm a parrot!";
    }
}

// 2.12 Singleton pattern
class Zoo
{
    private static $instance = null;
    private array $animals = [];

    // 2.8 Static method
    public static function getInstance(): Zoo
    {
        return self::$instance ??= new Zoo();
    }

    public function addAnimal(Animal $animal): void
    {
        $this->animals[] = $animal;
    }

    public function showAnimals(): string
    {
        $output = "Animals in the zoo:<br>";
        foreach ($this->animals as $animal) {
            $output .= $animal . "<br>";
        }
        return $output;
    }
}

$tiger = new Tiger("Sheru", 5, "Bengal Tiger");
$parrot = new Parrot("Polly", 2, "African Grey Parrot");

echo "Tiger age: {$tiger->getAge()} <br>";
echo "Tiger noise: {$tiger->makeNoise()} <br>";

echo "Parrot noise: {$parrot->makeNoise()} <br>";
echo $parrot->fly() . "<br>";
echo $tiger . "<br>";
echo $parrot . "<br>";


$zoo = Zoo::getInstance();
$zoo2 = Zoo::getInstance();

$zoo->addAnimal($tiger);
$zoo2->addAnimal($parrot);

echo "Are both zoo instances the same? " . ($zoo === $zoo2 ? "Yes" : "No") . "<br>";

echo $zoo->showAnimals();
echo $zoo2->showAnimals();