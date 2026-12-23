<?php
echo "<h2>For Loop</h2>";
for ($x = 0; $x <= 10; $x += 2) {
    echo "Even number: $x <br>";
}

echo "<hr>" . "<h2>While Loop</h2>";
$i = 5;
while ($i < 5) {
    echo "The number is: $i <br>";
    $i++; // IMPORTANT: Increment to avoid infinite loop!
}

echo "<hr>" . "<h2>Do While Loop</h2>";
$b = 5;
do {
    echo "The number is: $b <br>";
    $b++; // Increment
} while ($b < 5);

echo "<hr>" . "<h2>ForEach Loop</h2>";

$students = ["Abu", "Raj", "Nilam", "Ali"];

foreach ($students as $name) {
    echo "Student Name: $name <br>";
}


echo "<hr><h2>Multiplication Table for 5</h2>";

for ($i = 1; $i <= 12; $i++) {
    $result = $i * 5;
    echo "$i x 5 = $result <br>";
}


?>









<span style="padding : 1500px;"> </span>