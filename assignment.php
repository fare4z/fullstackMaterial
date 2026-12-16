<?php

// Using Shorthand Assignment Operators
$x = 15; // Assigns the value 15
echo $x . "<br>";
$x += 15; // Addition assignment (x = x + 15)
echo $x . "<br>";
$x -= 15; // Subtraction assignment (x = x - 15)
echo $x . "<br>";
$x *= 15; // Multiplication assignment (x = x * 15)
echo $x . "<br>";
$x /= 15; // Division assignment (x = x / 15)
echo $x . "<br>";
$x %= 15; // Modulus assignment (x = x % 15)
echo $x . "<br>";



echo "<h3>Equal VS Identical Operator</h3>";

$umur = 12;
$age = "12";

if ($umur === $age) {
    echo "True";
} else {
    echo "False";
}
