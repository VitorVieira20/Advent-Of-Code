<?php

$filePath = "06/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$coordinates = [];
foreach ($lines as $line) {
    [$x, $y] = explode(',', trim($line));
    $coordinates[] = ['x' => $x, 'y' => $y];
}

$minX = $minY = PHP_INT_MAX;
$maxX = $maxY = PHP_INT_MIN;
foreach ($coordinates as $coordinate) {
    $minX = min($minX, $coordinate['x']);
    $maxX = max($maxX, $coordinate['x']);
    $minY = min($minY, $coordinate['y']);
    $maxY = max($maxY, $coordinate['y']);
}

$rows = $maxY - $minY + 1;
$cols = $maxX - $minX + 1;

$grid = array_fill(0, $rows, array_fill(0, $cols, null));
$areaCounts = array_fill(0, count($coordinates), 0);

function manhattanDistance($x1, $y1, $x2, $y2) {
    return abs($x1 - $x2) + abs($y1 - $y2);
}

$infiniteAreas = [];
for ($r = 0; $r < $rows; $r++) {
    for ($c = 0; $c < $cols; $c++) {
        $minDist = PHP_INT_MAX;
        $closestAreas = [];

        foreach ($coordinates as $index => $coordinate) {
            $dist = manhattanDistance($c + $minX, $r + $minY, $coordinate['x'], $coordinate['y']);
            
            if ($dist < $minDist) {
                $minDist = $dist;
                $closestAreas = [$index];
            } elseif ($dist == $minDist) {
                $closestAreas[] = $index;
            }
        }

        if (count($closestAreas) == 1) {
            $index = $closestAreas[0];
            $grid[$r][$c] = $index;
            $areaCounts[$index]++;
        }
    }
}

foreach ([0, $rows - 1] as $row) {
    for ($c = 0; $c < $cols; $c++) {
        if ($grid[$row][$c] !== null) {
            $infiniteAreas[] = $grid[$row][$c];
        }
    }
}

foreach ([0, $cols - 1] as $col) {
    for ($r = 0; $r < $rows; $r++) {
        if ($grid[$r][$col] !== null) {
            $infiniteAreas[] = $grid[$r][$col];
        }
    }
}

$infiniteAreas = array_unique($infiniteAreas);
foreach ($infiniteAreas as $infiniteArea) {
    $areaCounts[$infiniteArea] = 0;
}

echo max($areaCounts) . PHP_EOL;