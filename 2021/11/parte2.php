<?php

$filePath = "11/input.txt";
$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$grid = [];
$rows = count($lines);
$cols = strlen($lines[0]);

for ($i = 0; $i < $rows; $i++) {
    for ($j = 0; $j < $cols; $j++) {
        $grid[$i][$j] = intval($lines[$i][$j]);
    }
}

function getNeighbors($x, $y, $rows, $cols) {
    $directions = [
        [-1, -1], [-1, 0], [-1, 1],
        [0, -1],          [0, 1],
        [1, -1], [1, 0], [1, 1]
    ];

    $neighbors = [];
    foreach ($directions as [$dx, $dy]) {
        $nx = $x + $dx;
        $ny = $y + $dy;
        if ($nx >= 0 && $nx < $rows && $ny >= 0 && $ny < $cols) {
            $neighbors[] = [$nx, $ny];
        }
    }
    return $neighbors;
}

function simulateStep(&$grid, $rows, $cols) {
    $flashed = [];
    $flashQueue = [];

    for ($i = 0; $i < $rows; $i++) {
        for ($j = 0; $j < $cols; $j++) {
            $grid[$i][$j]++;
            if ($grid[$i][$j] > 9) {
                $flashQueue[] = [$i, $j];
            }
        }
    }

    while (!empty($flashQueue)) {
        [$x, $y] = array_pop($flashQueue);

        if (isset($flashed["$x,$y"])) {
            continue;
        }

        $flashed["$x,$y"] = true;

        foreach (getNeighbors($x, $y, $rows, $cols) as [$nx, $ny]) {
            $grid[$nx][$ny]++;
            if ($grid[$nx][$ny] > 9 && !isset($flashed["$nx,$ny"])) {
                $flashQueue[] = [$nx, $ny];
            }
        }
    }

    foreach ($flashed as $key => $_) {
        [$x, $y] = explode(',', $key);
        $grid[$x][$y] = 0;
    }

    return count($flashed);
}

function simulate($grid, $rows, $cols, $steps) {
    $totalFlashes = 0;

    for ($step = 1; $step <= $steps; $step++) {
        $flashes = simulateStep($grid, $rows, $cols);
        $totalFlashes += $flashes;
    }
}

function findSynchronizationStep($grid, $rows, $cols) {
    $step = 0;

    while (true) {
        $step++;
        $flashes = simulateStep($grid, $rows, $cols);

        if ($flashes === $rows * $cols) {
            return $step;
        }
    }
}

$steps = 100;
simulate($grid, $rows, $cols, $steps);

$syncStep = findSynchronizationStep($grid, $rows, $cols);
echo $syncStep . PHP_EOL;