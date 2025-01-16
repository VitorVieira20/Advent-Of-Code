<?php

$filePath = "23/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$addToFactorial = [];

foreach ($lines as $line) {
    if (preg_match('/jnz (\d+) d/', $line, $matches)) {
        $addToFactorial[] = $matches[1];
    } elseif (preg_match('/cpy (\d+) c/', $line, $matches)) {
        $addToFactorial[] = $matches[1];
    }
}

function factorial($n) {
    $result = 1;
    for ($i = 1; $i <= $n; $i++) {
        $result *= $i;
    }
    return $result;
}

$a = 12;

$result = factorial($a) + $addToFactorial[0] * $addToFactorial[1];

echo $result. PHP_EOL;
