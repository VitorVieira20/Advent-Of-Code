<?php

$filePath = "17/input.txt";

$line = file($filePath, FILE_IGNORE_NEW_LINES)[0];

preg_match('/target area: x=(-?\d+)..(-?\d+), y=(-?\d+)..(-?\d+)/', $line, $matches);

$minX = (int)$matches[1];
$maxX = (int)$matches[2];
$minY = (int)$matches[3];
$maxY = (int)$matches[4];

$total = 0;

for ($vx = 0; $vx <= $maxX; $vx++) {
    for ($vy = $minY; $vy <= abs($minY); $vy++) {
        if (simulate($vx, $vy, $minX, $maxX, $minY, $maxY)) {
            $total++;
        }
    }
}

echo $total . PHP_EOL;

function simulate($vx, $vy, $minX, $maxX, $minY, $maxY)
{
    $currX = 0;
    $currY = 0;

    while (true) {
        $currX += $vx;
        $currY += $vy;

        if ($currX >= $minX && $currX <= $maxX && $currY >= $minY && $currY <= $maxY) {
            return true;
        }

        if ($currX > $maxX || $currY < $minY) {
            return false;
        }

        if ($vx > 0) {
            $vx--;
        } elseif ($vx < 0) {
            $vx++;
        }
        $vy--;
    }
}