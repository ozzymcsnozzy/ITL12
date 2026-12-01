<?php
// to 10 -> 3, 5, 7
function isPrime($number)
{
    $firstNum = 2;
    while ($firstNum < $number) {

        if ($number % $firstNum == 0) {
            $firstNum++;
            return false;
        }
        $firstNum++;
    }
    if ($number != 2) {
        return true;
    }
}

function CalcPrime($number)
{
    for ($i = 2; $i < $number; $i++) {
        if (isPrime($i)) {
            echo $i . "<br>";
        }
    }

}

function PrintPrimes($number)
{
    if ($number <= 2) {
        echo "Please enter a number with a value over 2";
        return 0;
    }

    echo "Primes until " . $number . "<br>";
    CalcPrime($number);

}

function PrintLogStars($number)
{
    echo "Stars Log(" . $number . ")<br>";

    for ($i = 1; $i < $number; $i++) {
        for ($j = 1; $j < log($i)*10; $j++) {
            echo "*";
        }
        echo "<br>";
    }

}

echo "<h1>Primzahlberechnung</h1>" . "<br>";

echo '
<form method="post">
Number: 
<input type="number" name="userNumber">
<input type="submit" value="Send">
</form>';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userNumber = htmlspecialchars($_POST["userNumber"]);
    PrintPrimes($userNumber);
    PrintLogStars(100);
}

