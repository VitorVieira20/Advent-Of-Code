<?php

// See if is in the map and if is a valid move
function is_valid_move($x, $y, $grid, $visited) {
    $rows = count($grid);
    $cols = count($grid[0]);
    return $x >= 0 && $x < $rows && $y >= 0 && $y < $cols && !$visited[$x][$y] && $grid[$x][$y] != ".";
}

// DFS to find acessible 9's
function dfs($x, $y, $grid, &$visited) {
    $visited[$x][$y] = true;
    $count = 0;
    
    if ($grid[$x][$y] == '9') {
        $count++;
    }
    
    $directions = [
        [-1, 0],
        [1, 0],
        [0, -1],
        [0, 1],
    ];

    foreach ($directions as $direction) {
        $nx = $x + $direction[0];
        $ny = $y + $direction[1];

        if (is_valid_move($nx, $ny, $grid, $visited) && $grid[$nx][$ny] == strval(intval($grid[$x][$y]) + 1)) {
            $count += dfs($nx, $ny, $grid, $visited);
        }
    }

    return $count;
}

function solve($grid) {
    $trailheads = [];
    $total_score = 0;
    $visited = array_fill(0, count($grid), array_fill(0, count($grid[0]), false));

    // Trailheads
    for ($i = 0; $i < count($grid); $i++) {
        for ($j = 0; $j < count($grid[0]); $j++) {
            if ($grid[$i][$j] == '0' && !$visited[$i][$j]) {
                // Add Trailhead
                $trailheads[] = [$i, $j];
            }
        }
    }

    // Calculate trailhead score
    foreach ($trailheads as $trailhead) {
        $visited2 = array_fill(0, count($grid), array_fill(0, count($grid[0]), false));
        $total_score += dfs($trailhead[0], $trailhead[1], $grid, $visited2);
    }

    return $total_score;
}

function read_input($filename) {
    $lines = file($filename, FILE_IGNORE_NEW_LINES);
    $grid = [];
    foreach ($lines as $line) {
        $grid[] = str_split($line);
    }
    return $grid;
}

$filePath = '10/input.txt';
$grid = read_input($filePath);

echo solve($grid) . PHP_EOL;
