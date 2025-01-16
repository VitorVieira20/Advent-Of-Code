<?php

$filePath = "01/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$instructions = str_split($lines[0]);

$floor = 0;
$position = 0;

foreach ($instructions as $index => $instruction) {
    if ($instruction == ')') {
        $floor--;
    } else {
        $floor++;
    }

    if ($floor == -1) {
        $position = $index + 1;
        break;
    }
}

echo $position . PHP_EOL;