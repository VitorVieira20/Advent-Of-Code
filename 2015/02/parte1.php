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
    $total += 2 * $l * $w;
    $total += 2 * $w * $h;
    $total += 2 * $h * $l;
    $sides = [$l * $w, $w * $h, $h * $l];
    $total += min($sides);
}

echo $total . PHP_EOL;