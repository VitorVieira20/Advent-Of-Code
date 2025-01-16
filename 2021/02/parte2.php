<?php

$filePath = "02/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$instructions = [];

foreach ($lines as $line) {
    preg_match('/(\w+) (\d+)/', $line, $matches);
    $instructions[] = [strtoupper(substr($matches[1], 0, 1)), $matches[2]];
}

$horizontal = $depth = $aim = 0;

foreach ($instructions as [$direction, $len]) {
    switch ($direction) {
        case 'F':
            $horizontal += $len;
            $depth += $aim * $len;
            break;
        case 'D':
            $aim += $len;
            break;
        case 'U':
            $aim -= $len;
            break;
    }
}

echo $horizontal * $depth . PHP_EOL;