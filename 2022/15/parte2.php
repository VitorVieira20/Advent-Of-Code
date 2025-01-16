<?php

$filePath = "15/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$maxCoord = 4000000;

$sensors = [];

foreach ($lines as $line) {
    preg_match('/Sensor at x=(-?\d+), y=(-?\d+): closest beacon is at x=(-?\d+), y=(-?\d+)/', $line, $matches);
    
    $sx = (int)$matches[1];
    $sy = (int)$matches[2];
    $bx = (int)$matches[3];
    $by = (int)$matches[4];

    $distance = abs($sx - $bx) + abs($sy - $by);
    $sensors[] = [$sx, $sy, $distance];
}

for ($y = 0; $y <= $maxCoord; $y++) {
    $intervals = [];

    foreach ($sensors as [$sx, $sy, $distance]) {
        $offset = $distance - abs($sy - $y);
        if ($offset < 0) {
            continue;
        }

        $lx = max(0, $sx - $offset);
        $hx = min($maxCoord, $sx + $offset);

        $intervals[] = [$lx, $hx];
    }

    usort($intervals, fn($a, $b) => $a[0] <=> $b[0]);

    $mergedIntervals = [];
    foreach ($intervals as $interval) {
        if (empty($mergedIntervals)) {
            $mergedIntervals[] = $interval;
            continue;
        }

        [$prevStart, $prevEnd] = end($mergedIntervals);
        [$start, $end] = $interval;

        if ($start > $prevEnd + 1) {
            $mergedIntervals[] = $interval;
        } else {
            $mergedIntervals[key($mergedIntervals)][1] = max($prevEnd, $end);
        }
    }

    $x = 0;
    foreach ($mergedIntervals as [$start, $end]) {
        if ($x < $start) {
            echo ($x * 4000000 + $y) . PHP_EOL;
            exit(0);
        }
        $x = max($x, $end + 1);

        if ($x > $maxCoord) {
            break;
        }
    }
}
