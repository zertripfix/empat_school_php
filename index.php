<?php
// 1
// 1.1 - Development environment: VS Code
// 1.2 - Local server: php -S localhost:8000

// 1.3 - Variables & strings
$name = "Denis";
$age = 23;

echo ($age += 2) . "<br>";

// 1.4 - Concatenation
echo "Name: " . $name . ", Age: " . $age . "<br>";
echo "Name: $name, Age: $age";

echo "<br>";
// 1.5 - Arrays & associative arrays
$numbers = [1, 4, 5, 3];
$user = [
    "name" => $name,
    "age" => $age,
    "email" => "zertripfix@gmail.com"
];

$multidimArray = [
    "fruits" => ['apple', 'pineapple', 'applepan'],
    "vegetables" => ['potato', 'onion', 'pepper', 'cabbage'],

];

echo $numbers[0] . "<br>";
echo "{$user["email"]} - {$user["name"]}" . "<br><br>";

foreach ($multidimArray as $key => $value) {
    echo $key . ":<br>";
    for ($i = 0; $i < count($value); $i++) {
        echo $value[$i] . "<br>";
    }
    echo "<br>";
}


// 1.6 - explode / implode
$fruitsString = "apple,banana,pineapple";
$fruitsArray = explode(',', $fruitsString);
print_r($fruitsArray);

$newFruitsString = implode('|||', $fruitsArray);
echo "<br>$newFruitsString <br><br>";


// 1.7 - Variable Variables (розіменування змінних)
$varName = "tararam";
$$varName = "bambam";
echo "<br> $tararam <br><br>";

// 1.8 - Comprasion
$a = 5;
$b = '5';
var_dump($a == $b); //equals
echo"<br>";
var_dump($a === $b); //identical
echo"<br><br>";

// 1.9 - Type castingvar_dump
$strNum = "25";
var_dump($strNum);
$intNum = (int) $strNum;
echo "<br>";
var_dump($intNum);







