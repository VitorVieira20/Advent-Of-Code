<?php

$filePath = "06/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

preg_match_all('/(\d+)/', $lines[0], $matches);

$banks = $matches[0];
$seen = [];
$cycles = 0;

while (true) {
    $state = implode($banks);

    if (isset($seen[$state])) {
        break;
    }

    $seen[$state] = true;

    split($banks);
    $cycles++;
}

echo $cycles . PHP_EOL;

function split(&$banks) 
{
    $max = max($banks);
    $index = array_search($max, $banks);

    $banks[$index] = 0;

    for ($i = 1; $i <= $max; $i++) {
        $next = ($i + $index) % count($banks);
        $banks[$next] += 1;
    }
}