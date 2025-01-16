<?php

// Reads the grid from a file and returns it as an array of strings
function readGrid(string $filePath): array {
    return file($filePath, FILE_IGNORE_NEW_LINES);
}

// Processes the grid starting from a specific cell and direction (r, c, dr, dc)
// Uses a queue to explore the grid and calculates the number of unique cells visited
function calc(array $grid, int $r, int $c, int $dr, int $dc): int {
    $a = [[$r, $c, $dr, $dc]];
    $seen = [];
    $q = $a;

    while (!empty($q)) {
        // Dequeue the first element
        [$r, $c, $dr, $dc] = array_shift($q);

        // Update coordinates
        $r += $dr;
        $c += $dc;

        // Check grid boundaries
        if ($r < 0 || $r >= count($grid) || $c < 0 || $c >= strlen($grid[0])) {
            continue;
        }

        // Current character in the grid
        $ch = $grid[$r][$c];

        // Handle different grid characters and movement rules
        if ($ch === "." || ($ch === "-" && $dc != 0) || ($ch === "|" && $dr != 0)) {
            $state = "$r,$c,$dr,$dc";
            if (!isset($seen[$state])) {
                $seen[$state] = true;
                $q[] = [$r, $c, $dr, $dc];
            }
        } elseif ($ch === "/") {
            $newDr = -$dc;
            $newDc = -$dr;
            $state = "$r,$c,$newDr,$newDc";
            if (!isset($seen[$state])) {
                $seen[$state] = true;
                $q[] = [$r, $c, $newDr, $newDc];
            }
        } elseif ($ch === "\\") {
            $newDr = $dc;
            $newDc = $dr;
            $state = "$r,$c,$newDr,$newDc";
            if (!isset($seen[$state])) {
                $seen[$state] = true;
                $q[] = [$r, $c, $newDr, $newDc];
            }
        } else {
            $directions = ($ch === "|") ? [[1, 0], [-1, 0]] : [[0, 1], [0, -1]];
            foreach ($directions as [$newDr, $newDc]) {
                $state = "$r,$c,$newDr,$newDc";
                if (!isset($seen[$state])) {
                    $seen[$state] = true;
                    $q[] = [$r, $c, $newDr, $newDc];
                }
            }
        }
    }

    // Calculate unique coordinates
    $coords = [];
    foreach ($seen as $key => $_) {
        [$r, $c] = explode(",", $key);
        $coords["$r,$c"] = true;
    }

    return count($coords);
}

// Iterates over the edges of the grid to calculate the maximum reachable cells
function calculateMaxValue(array $grid): int {
    $maxVal = 0;

    // Check grid edges (rows)
    for ($r = 0; $r < count($grid); $r++) {
        $maxVal = max($maxVal, calc($grid, $r, -1, 0, 1));
        $maxVal = max($maxVal, calc($grid, $r, strlen($grid[0]), 0, -1));
    }

    // Check grid edges (columns)
    for ($c = 0; $c < strlen($grid[0]); $c++) {
        $maxVal = max($maxVal, calc($grid, -1, $c, 1, 0));
        $maxVal = max($maxVal, calc($grid, count($grid), $c, -1, 0));
    }

    return $maxVal;
}

$filePath = "16/input.txt";

$grid = readGrid($filePath);

$maxVal = calculateMaxValue($grid);

echo $maxVal . PHP_EOL;
