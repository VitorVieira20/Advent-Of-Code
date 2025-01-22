<?php

$filePath = "22/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$depth = (int) explode(': ', $lines[0])[1];
[$targetX, $targetY] = array_map('intval', explode(',', explode(': ', $lines[1])[1]));

$maxX = $targetX + 50;
$maxY = $targetY + 50;

$erosionLevels = [];
$regionTypes = [];

for ($y = 0; $y <= $maxY; $y++) {
    for ($x = 0; $x <= $maxX; $x++) {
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

        $regionTypes[$y][$x] = $erosionLevel % 3;
    }
}

const ROCKY = 0;
const WET = 1;
const NARROW = 2;

const TORCH = 0;
const CLIMBING_GEAR = 1;
const NEITHER = 2;

$allowedEquipment = [
    ROCKY => [TORCH, CLIMBING_GEAR],
    WET => [CLIMBING_GEAR, NEITHER],
    NARROW => [TORCH, NEITHER],
];

function heuristic($x, $y, $targetX, $targetY) {
    return abs($targetX - $x) + abs($targetY - $y);
}

function findShortestPath($regionTypes, $allowedEquipment, $targetX, $targetY) {
    $pq = new SplPriorityQueue();
    $distances = [];
    $visited = [];

    $startState = [0, 0, 0, TORCH];
    $pq->insert($startState, 0);
    $distances["0,0," . TORCH] = 0;

    while (!$pq->isEmpty()) {
        [$time, $x, $y, $equipment] = $pq->extract();

        $stateKey = "$x,$y,$equipment";
        if (isset($visited[$stateKey])) continue;
        $visited[$stateKey] = true;

        if ($x === $targetX && $y === $targetY && $equipment === TORCH) {
            return $time;
        }

        foreach ([[-1, 0], [1, 0], [0, -1], [0, 1]] as [$dx, $dy]) {
            $nx = $x + $dx;
            $ny = $y + $dy;

            if ($nx < 0 || $ny < 0 || !isset($regionTypes[$ny][$nx])) continue;

            $nextRegionType = $regionTypes[$ny][$nx];
            if (!in_array($equipment, $allowedEquipment[$nextRegionType])) continue;

            $nextTime = $time + 1;
            $nextStateKey = "$nx,$ny,$equipment";

            if (!isset($distances[$nextStateKey]) || $nextTime < $distances[$nextStateKey]) {
                $distances[$nextStateKey] = $nextTime;
                $priority = $nextTime + heuristic($nx, $ny, $targetX, $targetY);
                $pq->insert([$nextTime, $nx, $ny, $equipment], -$priority);
            }
        }

        foreach ($allowedEquipment[$regionTypes[$y][$x]] as $newEquipment) {
            if ($newEquipment === $equipment) continue;

            $nextTime = $time + 7;
            $nextStateKey = "$x,$y,$newEquipment";

            if (!isset($distances[$nextStateKey]) || $nextTime < $distances[$nextStateKey]) {
                $distances[$nextStateKey] = $nextTime;
                $priority = $nextTime + heuristic($x, $y, $targetX, $targetY);
                $pq->insert([$nextTime, $x, $y, $newEquipment], -$priority);
            }
        }
    }

    return PHP_INT_MAX;
}

echo findShortestPath($regionTypes, $allowedEquipment, $targetX, $targetY) . PHP_EOL;