<?php

$filePath = "02/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$sum = 0;

foreach ($lines as $line) {
    preg_match_all('/(\d+)/', $line, $matches);
    $sum += max($matches[0]) - min($matches[0]);
}

echo $sum . PHP_EOL;