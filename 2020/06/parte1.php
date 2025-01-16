<?php

$filePath = "06/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$index = 0;

$groups = [];

foreach ($lines as $line) {
    if ($line === '') {
        $index++;
    } else {
        $answers = str_split($line);
        foreach ($answers as $answer) {
            $groups[$index][$answer] = true;
        }
    }
}

$total = 0;

foreach ($groups as $group) {
    $total += count($group);
}

echo $total . PHP_EOL;