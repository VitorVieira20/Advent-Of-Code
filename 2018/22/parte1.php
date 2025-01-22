<?php

$filePath = "22/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$depth = (int) explode(': ', $lines[0])[1];
[$targetX, $targetY] = array_map('intval', explode(',', explode(': ', $lines[1])[1]));

$erosionLevels = [];
$totalRisk = 0;

for ($y = 0; $y <= $targetY; $y++) {
    for ($x = 0; $x <= $targetX; $x++) {
        if (($x === 0 && $y === 0) || ($x === $targetX && $y === $targetY)) {
            $geologicIndex = 0;
        } elseif ($y === 0) {
            $geologicIndex = $x * 16807;
        } elseif ($x === 0) {
            $geologicIndex = $y * 48271;
        } else {
            $geologicIndex = $erosionLevels[$y][$x - 1] * $erosionLevels[$y - 1][$x];
        }

        $erosionLevel = ($geologicIndex + $depth) % 20183;
        $erosionLevels[$y][$x] = $erosionLevel;

        $regionType = $erosionLevel % 3;

        $totalRisk += $regionType;
    }
}

echo $totalRisk . PHP_EOL;