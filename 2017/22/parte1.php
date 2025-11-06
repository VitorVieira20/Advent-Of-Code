<?php

$filePath = '22/input.txt';

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$grid = [];

foreach ($lines as $line) {
    $grid[] = str_split($line);
}

$iterations = 10000;

$size = count($grid);
$x = floor($size / 2);
$y = floor($size / 2);

$direction = 0;
$infectedCount = 0;

$directions = [
    [-1, 0],
    [0, 1],
    [1, 0],
    [0, -1]
];

for ($i = 0; $i < $iterations; $i++) {
    if ($grid[$x][$y] === '.') {
        $direction = ($direction + 3) % 4;
        $grid[$x][$y] = '#';
        $infectedCount++;
    } else {
        $direction = ($direction + 1) % 4;
        $grid[$x][$y] = '.';
    }

    $x += $directions[$direction][0];
    $y += $directions[$direction][1];

    if (!isset($grid[$x])) {
        $grid[$x] = array_fill(0, count($grid[0]), '.');
    }
    if (!isset($grid[$x][$y])) {
        $grid[$x][$y] = '.';
    }
}

echo $infectedCount . PHP_EOL;
