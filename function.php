<?php
function greetStudent($name)
{
    echo "Hello $name, welcome to Full Stack class!<br>";
}

function greetStudentClass($name, $class)
{
    echo "Hello $name , from class $class <br>";
}



$studentName = ["Fareez", "Ali", "Abu", "Leo", "Aminah"];

foreach ($studentName as $namaPelajar) {
    greetStudent($namaPelajar);
    echo "<hr>";
}

greetStudentClass("Fareez", "DIT4X");

echo "<h2>Return Value</h2>";

function calculateTotal($price, $quantity)
{
    $total = $price * $quantity;
    return $total;
}

$bill = calculateTotal(10, 5);
echo "Total Bill: RM " . $bill;


echo "<hr>";
echo "<h3>BMI Calculator</h3>";

function checkBMI($weight, $height)
{
    $bmi = $weight / ($height * $height);
    return $bmi;
}

function bmiDesc($bmi)
{
    if ($bmi < 18.5) {
        return "Kurang Berat Badan (Underweight)";
    } elseif ($bmi >= 18.5 && $bmi <= 22.9) {
        return "Berat Badan Normal / Ideal";
    } elseif ($bmi >= 23.0 && $bmi <= 27.4) {
        return "Berlebihan Berat Badan (Overweight)";
    } else {
        return "Obesiti (Obese)";
    }
}

$myBMI = checkBMI(60, 1.7); // 60kg and 1.7m
echo "Your BMI is: " . number_format($myBMI, 2);
echo "<br>Your BMI status is : " . bmiDesc($myBMI);


echo "<hr>";
echo "<h3>Built In Function</h3>";


echo "Strlen <br>";
$password = "  PASSWORD ";

$checkPassword = strlen($password);
$cleanPassword = trim($password);

echo $checkPassword;
echo "<br>";
echo strlen($cleanPassword);

if ($checkPassword >= 8) {
    echo "<br>Pendaftaran Dibenarkan";
} else {
    echo "<br>Password kurang dari 8 karakter";
}
echo "<br>";
echo strtolower($password);









?>
<span style="padding: 2000px;"></span>