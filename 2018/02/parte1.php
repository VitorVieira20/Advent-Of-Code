<?php

$filePath = "02/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$twos = 0;
$threes = 0;

foreach ($lines as $line) {
    $array = array_count_values(str_split($line));

    if (in_array(2, $array)) $twos++;
    if (in_array(3, $array)) $threes++;
}

echo $twos * $threes . PHP_EOL;