<?php

$filePath = "09/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$numbers = array_map('intval', $lines);

$preamble = 25;
$analyze = [];

for ($i = 0; $i < $preamble; $i++) {
    $analyze[] = $numbers[$i];
}

for ($i = $preamble; $i < count($numbers); $i++) {
    $currentNumber = $numbers[$i];

    if (!valid($currentNumber, $analyze)) {
        echo $currentNumber . PHP_EOL;
        break;
    }

    array_shift($analyze);
    $analyze[] = $currentNumber;
}

function valid($number, $analyze)
{
    for ($i = 0; $i < count($analyze) - 1; $i++) {
        for ($j = $i + 1; $j < count($analyze); $j++) {
            if ($analyze[$i] + $analyze[$j] === $number) {
                return true;
            }
        }
    }

    return false;
}