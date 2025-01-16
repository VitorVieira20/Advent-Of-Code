<?php

$filePath = "03/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$rucksack = [];

$index = 0;
$counter = 0;

foreach ($lines as $line) {
    $counter++;
    $rucksack[$index][] = $line;
    if ($counter === 3) {
        $index++;
        $counter = 0;
    }
}

foreach ($rucksack as $key => $value) {
    $badge = implode(array_unique(array_intersect(str_split($value[0]), str_split($value[1]), str_split($value[2]))));
    $rucksack[$key] = $badge;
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