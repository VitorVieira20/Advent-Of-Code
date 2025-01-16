<?php

$filePath = "02/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$instructions = [];

foreach ($lines as $line) {
    $instructions[] = str_split($line);
}

$grid = [
    ['.', '.', '1', '.', '.'],
    ['.', '2', '3', '4', '.'],
    ['5', '6', '7', '8', '9'],
    ['.', 'A', 'B', 'C', '.'],
    ['.', '.', 'D', '.', '.'],
];

$start = [];

for ($i = 0; $i < count($grid); $i++) {
    for ($j = 0; $j < count($grid[0]); $j++) {
        if ($grid[$i][$j] == "5") {
            $start = [$i, $j];
            break 2;
        }
    }
}

[$r, $c] = $start;

$code = "";

foreach ($instructions as $instruction) {
    foreach ($instruction as $direction) {
        if ($direction == "U" && isset($grid[$r - 1][$c]) && $grid[$r - 1][$c] !== '.') {
            $r--;
        } else if ($direction == "D" && isset($grid[$r + 1][$c]) && $grid[$r + 1][$c] !== '.') {
            $r++;
        } elseif ($direction == "L" && isset($grid[$r][$c - 1]) && $grid[$r][$c - 1] !== '.') {
            $c--;
        } elseif ($direction == "R" && isset($grid[$r][$c + 1]) && $grid[$r][$c + 1] !== '.') {
            $c++;
        }
    }

    $code .= $grid[$r][$c];
}

echo $code . PHP_EOL;