<?php
// 1. BASIC PHP
echo "Hello World!";
echo "<br><br>";


// 2. VARIABLES
$x = 5;
$y = 10;

echo $x + $y;
echo "<br><br>";


// 3. DATA TYPES
$name = "Nova";
$age = 20;
$price = 10.5;

var_dump($name);
echo "<br>";
var_dump($age);
echo "<br>";
var_dump($price);
echo "<br><br>";


// 4. STRINGS
$text = " Hello PHP ";

echo trim($text);
echo "<br>";
echo substr($text, 1, 5);
echo "<br>";
echo chr(65);
echo "<br><br>";


// 5. NUMBERS & CASTING
$x = 123.45;
echo (int)$x;

echo "<br>";

$y = "456.78";
echo (int)$y;
echo "<br><br>";


// 6. MATH FUNCTIONS
echo pi() . "<br>";
echo min(1, 5, 10) . "<br>";
echo max(1, 5, 10) . "<br>";
echo sqrt(25) . "<br>";
echo rand(1, 10);
echo "<br><br>";


// 7. CONSTANTS
define("SITE_NAME", "My Website");

echo SITE_NAME;
echo "<br><br>";


// 8. OPERATORS
$x = 10;
$y = 3;

echo $x + $y;
echo "<br>";
echo $x % $y;
echo "<br><br>";


// 9. COMPARISON
$x = 10;
$y = "10";

var_dump($x == $y);
echo "<br>";
var_dump($x === $y);
echo "<br><br>";


// 10. IF ELSE
$x = 7;

if ($x > 5) {
    echo "Greater";
} else {
    echo "Smaller";
}
echo "<br><br>";


// 11. LOOPS

// for loop
for ($i = 1; $i <= 5; $i++) {
    echo $i . "<br>";
}
echo "<br>";

// foreach loop
$colors = array("Red", "Green", "Blue");

foreach ($colors as $color) {
    echo $color . "<br>";
}
echo "<br>";


// 12. FUNCTIONS
function greet($name) {
    return "Hello " . $name;
}

echo greet("Student");
echo "<br><br>";


// 13. ARRAYS
$cars = array("Volvo", "BMW", "Toyota");

echo $cars[1];
echo "<br><br>";


// 14. MULTIDIMENSIONAL ARRAY
$cars = array(
  array("Volvo", 22),
  array("BMW", 15)
);

echo $cars[1][0];
?>
