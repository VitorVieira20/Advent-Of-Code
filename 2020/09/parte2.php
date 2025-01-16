<?php

$filePath = "09/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$numbers = array_map('intval', $lines);

$preamble = 25;
$analyze = [];

$invalidNumber = null;

for ($i = 0; $i < $preamble; $i++) {
    $analyze[] = $numbers[$i];
}

for ($i = $preamble; $i < count($numbers); $i++) {
    $currentNumber = $numbers[$i];

    if (!valid($currentNumber, $analyze)) {
        $invalidNumber = $currentNumber;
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

$sequence = findContiguousSet($numbers, $invalidNumber);

if ($sequence !== null) {
    $min = min($sequence);
    $max = max($sequence);

    $encryptionWeakness = $min + $max;
    echo $encryptionWeakness . PHP_EOL;
}

function findContiguousSet($numbers, $target)
{
    for ($start = 0; $start < count($numbers); $start++) {
        $sum = 0;

        for ($end = $start; $end < count($numbers); $end++) {
            $sum += $numbers[$end];

            if ($sum === $target) {
                return array_slice($numbers, $start, $end - $start + 1);
            }

            if ($sum > $target) {
                break;
            }
        }
    }

    return null;
}
