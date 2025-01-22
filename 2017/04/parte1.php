<?php

$filePath = "04/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$total = 0;

foreach ($lines as $line) {
    $chars = explode(' ', $line);
    if (count(array_unique($chars)) === count($chars)) {
        $total++;
    }
}

echo $total . PHP_EOL;