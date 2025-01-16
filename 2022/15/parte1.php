<?php

$filePath = "15/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$targetRow = 2000000;

$intervals = [];
$known = [];

foreach ($lines as $index => $line) {
    preg_match('/Sensor at x=(-?\d+), y=(-?\d+): closest beacon is at x=(-?\d+), y=(-?\d+)/', $line, $matches);
    
    $sx = (int)$matches[1];
    $sy = (int)$matches[2];
    $bx = (int)$matches[3];
    $by = (int)$matches[4];

    $distance = abs($sx - $bx) + abs($sy - $by);

    $offset = $distance - abs($sy - $targetRow);
    if ($offset < 0) {
        continue;
    }

    $lx = $sx - $offset;
    $hx = $sx + $offset;

    $intervals[] = [$lx, $hx];

    if ($by === $targetRow) {
        $known[$bx] = true;
    }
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

$impossibleCount = 0;

foreach ($mergedIntervals as [$start, $end]) {
    for ($x = $start; $x <= $end; $x++) {
        if (!isset($known[$x])) {
            $impossibleCount++;
        }
    }
}

echo $impossibleCount . PHP_EOL;