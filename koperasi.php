<?php 
echo "<h3>Koperasi PKT</h3> <br>";

$quantity = 5;
$price_perItem = 4.00;
$tax = 0.06;

$total = $quantity * $price_perItem;
$price_after_disc = $total - 2;

$sstAmount = $price_after_disc * 0.06;
$final_total = $price_after_disc + $sstAmount;

echo "RM ". number_format($final_total,2);