<?php

$filePath = "17/input.txt";

$line = file($filePath, FILE_IGNORE_NEW_LINES)[0];

preg_match('/target area: x=(-?\d+)..(-?\d+), y=(-?\d+)..(-?\d+)/', $line, $matches);

$minX = (int)$matches[1];
$maxX = (int)$matches[2];
$minY = (int)$matches[3];
$maxY = (int)$matches[4];

$maxHeight = PHP_INT_MIN;
$bestVelocity = [];

for ($vx = 0; $vx <= $maxX; $vx++) {
    for ($vy = $minY; $vy <= abs($minY); $vy++) {
        [$hit, $maxYReached] = simulate($vx, $vy, $minX, $maxX, $minY, $maxY);
        if ($hit && $maxYReached > $maxHeight) {
            $maxHeight = $maxYReached;
            $bestVelocity = [$vx, $vy];
        }
    }
}

echo $maxHeight . PHP_EOL;

function simulate($vx, $vy, $minX, $maxX, $minY, $maxY)
{
    $currX = 0;
    $currY = 0;
    $maxYReached = PHP_INT_MIN;

    while (true) {
        $currX += $vx;
        $currY += $vy;

        $maxYReached = max($maxYReached, $currY);

        if ($currX >= $minX && $currX <= $maxX && $currY >= $minY && $currY <= $maxY) {
            return [true, $maxYReached];
        }

        if ($currX > $maxX || $currY < $minY) {
            return [false, null];
        }

        if ($vx > 0) {
            $vx--;
        } elseif ($vx < 0) {
            $vx++;
        }
        $vy--;
    }
}