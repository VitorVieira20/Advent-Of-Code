<?php

$filePath = "07/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES)[0];

$crabs = explode(',', $lines);

$max = max($crabs);
$min = min($crabs);

$totals = [];

for ($i = $min; $i <= $max; $i++) {
    $total = 0;

    foreach ($crabs as $crab) {
        $total += abs($crab - $i);
    }

    $totals[$i] = $total;
}

echo min($totals) . PHP_EOL;