<?php 
$age = 17;

if ($age >= 18) {
    echo "Eligible to vote<br>";
} else {
    echo "Not eligible to vote<br>";
}

echo "<br>";

$number = 15;

if ($number % 2 == 0) {
    echo "$number is Even<br>";
} else {
    echo "$number is Odd<br>";
}

echo "<br>";

$a = 10;
$b = 20;

echo "Equal? " . ($a == $b ? "Yes" : "No") . "<br>";
echo "Not Equal? " . ($a != $b ? "Yes" : "No") . "<br>";
echo "Greater? " . ($a > $b ? "Yes" : "No") . "<br>";
echo "Less? " . ($a < $b ? "Yes" : "No") . "<br><br>";

?>
