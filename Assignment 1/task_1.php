<?php
$integer = 10;
$float = 3.14;
$string = "Hello PHP";
$boolean = true;
$array = [1, 2, 3, 4];

echo "Integer: $integer, Type: " . gettype($integer) . "<br>";
echo "Float: $float, Type: " . gettype($float) . "<br>";
echo "String: $string, Type: " . gettype($string) . "<br>";
echo "Boolean: $boolean, Type: " . gettype($boolean) . "<br>";
echo "Array Type: " . gettype($array) . "<br><br>";

$book = [
    "title" => "The Alchemist",
    "author" => "Paulo Coelho",
    "year" => 1988,
    "genre" => "Fiction"
];

echo "Book Title: " . $book["title"] . "<br>";
echo "Author: " . $book["author"] . "<br><br>";

?>