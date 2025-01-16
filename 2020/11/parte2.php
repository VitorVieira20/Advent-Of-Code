<?php

$filePath = "11/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$grid = [];

foreach ($lines as $r => $row) {
    $row = str_split($row);
    foreach ($row as $c => $cell) {
        $grid[$r][$c] = $cell;
    }
}

function simulate($grid) {
    $rows = count($grid);
    $cols = count($grid[0]);
    $changed = 0;
    $newGrid = [];

    for ($r = 0; $r < $rows; $r++) {
        for ($c = 0; $c < $cols; $c++) {
            if ($grid[$r][$c] === 'L') {
                if (occupied($grid, $r, $c) === 0) {
                    $newGrid[$r][$c] = '#';
                    $changed++;
                } else {
                    $newGrid[$r][$c] = $grid[$r][$c];
                }
            } elseif ($grid[$r][$c] === '#') {
                if (occupied($grid, $r, $c) >= 5) {
                    $changed++;
                    $newGrid[$r][$c] = 'L';
                } else {
                    $newGrid[$r][$c] = $grid[$r][$c];
                }
            } else {
                $newGrid[$r][$c] = $grid[$r][$c];
            }   
        }
    }

    return [$changed, $newGrid];
}

function occupied($grid, $r, $c) {
    $occupied = 0;

    foreach ([[0, 1], [0, -1], [1, 0], [-1, 0], [1, 1], [1, -1], [-1, 1], [-1, -1]] as [$dr, $dc]) {
        $nr = $r + $dr;
        $nc = $c + $dc;

        while (isset($grid[$nr][$nc])) {
            if ($grid[$nr][$nc] === 'L') {
                break;
            }

            if ($grid[$nr][$nc] === '#') {
                $occupied++;
                break;
            }

            $nr += $dr;
            $nc += $dc;
        }
    }

    return $occupied;
}

while (true) {
    [$changed, $grid] = simulate($grid);

    if ($changed === 0) {
        break;
    }
}

$total = 0;

for ($i = 0; $i < count($grid); $i++) {
    for ($j = 0; $j < count($grid[0]); $j++) {
        if ($grid[$i][$j] === '#') {
            $total++;
        }
    }
}

echo $total . PHP_EOL;