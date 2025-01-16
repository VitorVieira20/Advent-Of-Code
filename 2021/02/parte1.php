<?php

$filePath = "02/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$instructions = [];

foreach ($lines as $line) {
    preg_match('/(\w+) (\d+)/', $line, $matches);
    $instructions[] = [strtoupper(substr($matches[1], 0, 1)), $matches[2]];
}

$horizontal = $depth = 0;

foreach ($instructions as [$direction, $len]) {
    switch ($direction) {
        case 'F':
            $horizontal += $len;
            break;
        case 'D':
            $depth += $len;
            break;
        case 'U':
            $depth -= $len;
            break;
    }
}

echo $horizontal * $depth . PHP_EOL;