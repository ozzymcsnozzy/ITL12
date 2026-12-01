<?php

function CalcCalories($gender, $age, $height, $weight)
{
    switch ($gender) {
        case "female":
            return 655.1 + (9.6 * $weight) + (1.8 * $height) - (4.7 * $age);
        case "male":
            return 66.47 + (13.7 * $weight) + (5 * $height) - (6.8 * $age);
        default:
            echo "Error in CalcCalories";
            return 0;
    }

    // return match ($gender) { //Courtousey of Binder Uwe
    //     'female' =>  655.1 + (9.6 * $weight) + (1.8 * $height) - (4.7 * $age),
    //     'male' => 66.47 + (13.7 * $weight) + (5 * $height) - (6.8 * $age),
    //     default => 0
    // };
}

function CalcPal($gender, $age, $height, $weight, $sleep, $resting, $sitting, $lightWork, $moderateWork, $hardWork, $looseWeight)
{
    $dailyCalories = CalcCalories($gender, $age, $height, $weight);
    $pal = (((0.95 * $sleep) + (1.2 * $sitting) + (1.45 * $resting) + (1.7 * $lightWork) + (1.85 * $moderateWork) + (2.2 * $hardWork)) / 24);

    $palCalories = $dailyCalories * $pal;

    // echo "PalColories: " . $palCalories ."<br>";
    // echo "Pal: " . $pal."<br>";
    // echo "dailyCalories: " . $dailyCalories."<br>";
    // echo "$looseWeight: " . $looseWeight."<br>";

    if ($looseWeight == 'on') {
        echo "PalColories: " . ($palCalories - 400);
    } else {
        echo "PalColories: " . $palCalories . "<br>";
    }

}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];

    $resting = $_POST['resting'];
    $sitting = $_POST['sitting'];
    $lightActivity = $_POST['lightActivity'];
    $moderateActivity = $_POST['moderateActivity'];
    $intenseActivity = $_POST['intenseActivity'];
    $looseWeight = $_POST['looseWeight'];

    if ((24 - ($resting + $sitting + $lightActivity + $moderateActivity + $intenseActivity)) <= 0) {
        echo "A day only has 24 hours. Looks like you made a mistake when inputting your time spent on activities, do you not sleep?";
        return;
    }

    $sleep = (24 - ($resting + $sitting + $lightActivity + $moderateActivity + $intenseActivity));

    if ($sleep + $resting + $sitting + $lightActivity + $moderateActivity + $intenseActivity > 24) {
        echo "A day only has 24 hours. Looks like you made a mistake when inputting your time spent on activities";
        return;
    }

    CalcPal($gender, $age, $height, $weight, $sleep, $resting, $sitting, $lightWork, $moderateWork, $hardWork, $looseWeight);
}