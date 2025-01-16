<?php

$filePath = "18/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$cubes = [];

foreach ($lines as $index => $line) {
    [$x, $y, $z] = explode(",", $line);
    $cubes[$index] = [$x, $y, $z];
}

$grid = [];

foreach ($cubes as $cube) {
    [$x, $y, $z] = $cube;
    $grid["$x,$y,$z"] = true;
}

$totalSurfaceArea = 0;

foreach ($cubes as $cube) {
    [$x, $y, $z] = $cube;

    $exposedFaces = 6;

    $directions = [
        [$x + 1, $y, $z],
        [$x - 1, $y, $z],
        [$x, $y + 1, $z],
        [$x, $y - 1, $z],
        [$x, $y, $z + 1],
        [$x, $y, $z - 1],
    ];

    foreach ($directions as $dir) {
        $key = implode(",", $dir);
        if (isset($grid[$key])) {
            $exposedFaces--;
        }
    }

    $totalSurfaceArea += $exposedFaces;
}

echo $totalSurfaceArea . PHP_EOL;
