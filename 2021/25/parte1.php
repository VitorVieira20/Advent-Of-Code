<?php

$filePath = "25/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$grid = [];

foreach ($lines as $r => $row) {
    $row = str_split($row);
    foreach ($row as $c => $cell) {
        $grid[$r][$c] = $cell;
    }
}

function simulate($grid)
{
    $rows = count($grid);
    $cols = count($grid[0]);
    $newGrid = $grid;
    $moved = 0;

    for ($r = 0; $r < $rows; $r++) {
        for ($c = 0; $c < $cols; $c++) {
            if ($grid[$r][$c] === '>') {
                $nc = ($c + 1) % $cols;

                if ($grid[$r][$nc] === '.') {
                    $moved++;
                    $newGrid[$r][$nc] = '>';
                    $newGrid[$r][$c] = '.';
                }
            }
        }
    }

    $grid = $newGrid;

    for ($r = 0; $r < $rows; $r++) {
        for ($c = 0; $c < $cols; $c++) {
            if ($grid[$r][$c] === 'v') {
                $nr = ($r + 1) % $rows;

                if ($grid[$nr][$c] === '.') {
                    $moved++;
                    $newGrid[$nr][$c] = 'v';
                    $newGrid[$r][$c] = '.';
                }
            }
        }
    }

    return [$newGrid, $moved];
}

$step = 1;

while (true) {
    [$grid, $moved] = simulate($grid);

    if ($moved === 0) {
        echo $step . PHP_EOL;
        break;
    }

    $step++;
}
