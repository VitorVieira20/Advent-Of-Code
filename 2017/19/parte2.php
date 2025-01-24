<?php

$filePath = "19/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$grid = $lines;

function followPath($grid) {
    $x = strpos($grid[0], '|');
    $y = 0;
    $direction = [0, 1];
    $steps = 0;

    while (true) {
        $x += $direction[0];
        $y += $direction[1];
        $steps++;

        if (!isset($grid[$y][$x]) || $grid[$y][$x] === ' ') {
            break;
        }

        $char = $grid[$y][$x];

        if ($char === '+') {
            if ($direction === [0, 1] || $direction === [0, -1]) {
                if ($x > 0 && isset($grid[$y][$x - 1]) && $grid[$y][$x - 1] !== ' ') {
                    $direction = [-1, 0];
                } elseif (isset($grid[$y][$x + 1]) && $grid[$y][$x + 1] !== ' ') {
                    $direction = [1, 0];
                }
            } elseif ($direction === [1, 0] || $direction === [-1, 0]) {
                if ($y > 0 && isset($grid[$y - 1][$x]) && $grid[$y - 1][$x] !== ' ') {
                    $direction = [0, -1];
                } elseif (isset($grid[$y + 1][$x]) && $grid[$y + 1][$x] !== ' ') {
                    $direction = [0, 1];
                }
            }
        }
    }

    return $steps;
}

$steps = followPath($grid);

echo $steps . PHP_EOL;