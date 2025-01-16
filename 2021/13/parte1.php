<?php

$filePath = "13/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$grid = [];
$points = [];
$folds = [];
$minX = $minY = PHP_INT_MAX;
$maxX = $maxY = PHP_INT_MIN;

foreach ($lines as $index => $line) {
    if (preg_match('/fold along (\w)=(\d+)/', $line, $matches)) {
        $folds[] = [$matches[1], $matches[2]];
    } else {
        [$x, $y] = explode(',', $line);
        $minX = min($minX, $x);
        $minY = min($minY, $y);
        $maxX = max($maxX, $x);
        $maxY = max($maxY, $y);
        $points[] = [(int)$x, (int)$y];  
    }
}

$pointsMap = [];
foreach ($points as [$x, $y]) {
    $pointsMap["$x,$y"] = true;
}

function applyFold($fold, &$pointsMap) {
    [$axis, $line] = $fold;
    $newPointsMap = [];

    foreach ($pointsMap as $point => $exists) {
        [$x, $y] = explode(',', $point);
        if ($axis == 'x' && $x > $line) {
            $x = $line - ($x - $line);
        } elseif ($axis == 'y' && $y > $line) {
            $y = $line - ($y - $line);
        }

        $newPointsMap["$x,$y"] = true;
    }

    $pointsMap = $newPointsMap;
}

applyFold($folds[0], $pointsMap);

$visibleDots = count($pointsMap);

echo $visibleDots . PHP_EOL;
