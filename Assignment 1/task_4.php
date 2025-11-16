<?php 
$student = [
    "name" => "Satyam Thapa",
    "id" => "ST123",
    "grades" => [
        "Math" => 85,
        "Science" => 90,
        "English" => 80
    ]
];

$average = array_sum($student["grades"]) / count($student["grades"]);

if ($average >= 90) {
    $letter = "A";
} elseif ($average >= 80) {
    $letter = "B";
} elseif ($average >= 70) {
    $letter = "C";
} elseif ($average >= 60) {
    $letter = "D";
} else {
    $letter = "F";
}


echo "Student Name: " . $student["name"] . "<br>";
echo "Student ID: " . $student["id"] . "<br>";
echo "Average Grade: $average<br>";
echo "Letter Grade: $letter<br>";

?>