<?php 
$num1 = 20;
$num2 = 10;

echo "Addition: " . ($num1 + $num2) . "<br>";
echo "Subtraction: " . ($num1 - $num2) . "<br>";
echo "Multiplication: " . ($num1 * $num2) . "<br>";
echo "Division: " . ($num1 / $num2) . "<br><br>";

define("PI", 3.14159);
$radius = 5;

$circumference = 2 * PI * $radius;
$area = PI * $radius * $radius;

echo "Circumference: $circumference<br>";
echo "Area: $area<br><br>";
?>