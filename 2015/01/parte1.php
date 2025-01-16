<?php

$filePath = "01/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$instructions = str_split($lines[0]);

$floor = 0;

foreach ($instructions as $instruction) {
    if ($instruction == ')') {
        $floor--;
    } else {
        $floor++;
    }
}

echo $floor . PHP_EOL;