<?php

$filePath = "03/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$rucksack = [];

$index = 0;

foreach ($lines as $line) {
    $first = str_split(substr($line, 0, strlen($line) / 2));
    $second = str_split(substr($line, strlen($line) / 2));
    $rucksack[$index][] = implode(array_unique(array_intersect($first, $second)));
    $index++;
}

function getPriority($char) {
    if (ctype_lower($char)) {
        return ord($char) - ord('a') + 1;
    } elseif (ctype_upper($char)) {
        return ord($char) - ord('A') + 27;
    }
    return null;
}

$sum = 0;

foreach ($rucksack as $key => $value) {
    $sum += getPriority($value[0]);
}

echo $sum . PHP_EOL;