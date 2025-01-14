<?php

$filePath = "01/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$total = 0;

foreach ($lines as $line) {
    $total += $line;
}

echo $total . PHP_EOL;