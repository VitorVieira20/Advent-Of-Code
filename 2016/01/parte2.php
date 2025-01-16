<?php

$filePath = "01/input.txt";
$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$directions = explode(", ", $lines[0]);

// Definindo as rotações como vetores
$ROTATION = [
    'L' => [[0, 1], [-1, 0]],
    'R' => [[0, -1], [1, 0]]
];

$currentDirection = [0, 1];
$location = [0, 0];
$visited = [];

function findManhattan($loc) {
    return abs($loc[0]) + abs($loc[1]);
}

foreach ($directions as $instruction) {
    $rot = $instruction[0];
    $dist = (int)substr($instruction, 1);

    if ($rot === 'L') {
        $currentDirection = [-$currentDirection[1], $currentDirection[0]];
    } elseif ($rot === 'R') {
        $currentDirection = [$currentDirection[1], -$currentDirection[0]];
    }

    for ($i = 0; $i < $dist; $i++) {
        $location[0] += $currentDirection[0];
        $location[1] += $currentDirection[1];
        if (isset($visited["$location[0],$location[1]"])) {
            break 2;
        }

        $visited["$location[0],$location[1]"] = true;
    }
}

echo findManhattan($location) . PHP_EOL;