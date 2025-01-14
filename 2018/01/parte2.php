<?php

$filePath = "01/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$total = 0;
$totals = [];
$i = 0;

while (true) {
    $num = $lines[$i];
    $total += $num;

    if (in_array($total, $totals)) {
        echo $total . PHP_EOL;
        break;
    }

    $totals[] = $total;

    $i = ($i + 1) % count($lines);

}