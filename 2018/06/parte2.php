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

$regionSize = 0;

function manhattanDistance($x1, $y1, $x2, $y2) {
    return abs($x1 - $x2) + abs($y1 - $y2);
}

for ($r = 0; $r < $rows; $r++) {
    for ($c = 0; $c < $cols; $c++) {
        $totalDistance = 0;

        foreach ($coordinates as $coordinate) {
            $dist = manhattanDistance($c + $minX, $r + $minY, $coordinate['x'], $coordinate['y']);
            $totalDistance += $dist;
        }

        if ($totalDistance < 10000) {
            $regionSize++;
        }
    }
}

echo $regionSize . PHP_EOL;
