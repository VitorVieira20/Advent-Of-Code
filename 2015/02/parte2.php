<?php

$filePath = "02/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$gifts = [];

foreach ($lines as $index =>$line) {
    [$l, $w, $h] = explode("x", $line);
    $gifts[$index] = [$l, $w, $h];
}

$total = 0;

foreach ($gifts as [$l, $w, $h]) {
    $total += $l * $w * $h;
    $dimensions = [$l, $w, $h];
    sort($dimensions);
    $total += $dimensions[0] + $dimensions[0] + $dimensions[1] + $dimensions[1];
}

echo $total . PHP_EOL;