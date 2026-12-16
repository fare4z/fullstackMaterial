<?php
echo "<h3>Conditional Statement</h3>";

$language = "my";
$name = "Fareez";

if ($language == "en") {
    echo "Hi, Good Morning " .$name;
} elseif ($language == "my") {
    echo "Hai, Selamat Pagi " .$name;
} else {
    echo "Unknown Language";
}


echo "<hr>";

echo "<h3>Voting System</h3>";

$name = "Minah";
$warga = true;
$age = 18;

if ($warga && $age >= 18) {
 echo "$name Eligible to vote";
} else {
 echo "$name Not eligible";
}
