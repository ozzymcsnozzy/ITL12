<?php
// phpinfo();
$Liter1 = 40;
$Liter2 = 35;
$price = 1.985;
function calcLiters($liters, $price) {
 $sum = $liters * $price;  
 return $sum;
}

$sum2 = $Liter2 * $price;

echo "Wenn du " . $Liter2 . "L Diesel für " . $price . "€/L tankst, zahlst du: " . $Liter2 * $price . "€" . "<br>";
echo "Wenn du " . $Liter1 . "L Diesel für " . $price . "€/L tankst, zahlst du: " . calcLiters($Liter1,$price) . "€" . "<br>";
