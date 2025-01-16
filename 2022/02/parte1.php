<?php

$filePath = "02/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$rounds = [];
$index = 0;

foreach ($lines as $line) {
    [$opp, $me] = explode(" ", $line);
    $rounds[$index][] = $opp;
    $rounds[$index][] = $me;
    $index++;
}


function evaluateGame($round) {
    $score = 0;
    if ($round[0] == "A") {
        if ($round[1] == "Y") {
            $score = 8;
        } elseif ($round[1] == "X") {
            $score = 4;
        } else {
            $score = 3;
        }
    } elseif ($round[0] == "B") {
        if ($round[1] == "Z") {
            $score = 9;
        } elseif ($round[1] == "Y") {
            $score = 5;
        } else {
            $score = 1;
        }
    } else {
        if ($round[1] == "X") {
            $score = 7;
        } elseif ($round[1] == "Z") {
            $score = 6;
        } else {
            $score = 2;
        }
    }

    return $score;
}

$score = 0;
foreach ($rounds as $round) {
    $score += evaluateGame($round);
}

echo $score . PHP_EOL;