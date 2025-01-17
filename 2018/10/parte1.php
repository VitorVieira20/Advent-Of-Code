<?php

$filePath = "10/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$points = [];

$minR = $minC = PHP_INT_MAX;
$maxR = $maxC = PHP_INT_MIN;

foreach ($lines as $line) {
    preg_match('/position=<\s*(-?\d+),\s*(-?\d+)> velocity=<\s*(-?\d+),\s*(-?\d+)>/', $line, $matches);

    $minR = min($minR, $matches[2]);
    $maxR = max($maxR, $matches[2]);
    $minC = min($minC, $matches[1]);
    $maxC = max($maxC, $matches[1]);

    $points[] = [
        "position" => [
            "row" => (int)$matches[2],
            "col" => (int)$matches[1]
        ],
        "velocity" => [
            "row" => (int)$matches[4],
            "col" => (int)$matches[3]
        ]
    ];
}

function calculateMinMax($points, $seconds) {
    $minR = $minC = PHP_INT_MAX;
    $maxR = $maxC = PHP_INT_MIN;

    foreach ($points as $point) {
        if ($point['position']['row'] + $seconds * $point['velocity']['row'] < $minR) {
            $minR = $point['position']['row'];
        }
        if ($point['position']['row'] + $seconds * $point['velocity']['row'] > $maxR) {
            $maxR = $point['position']['row'];
        }

        if ($point['position']['col'] + $seconds * $point['velocity']['col']< $minC) {
            $minC = $point['position']['col'];
        }
        if ($point['position']['col'] + $seconds * $point['velocity']['col'] > $maxC) {
            $maxC = $point['position']['col'];
        }
    }

    return [
        'minR' => $minR,
        'maxR' => $maxR,
        'minC' => $minC,
        'maxC' => $maxC
    ];
}

function displayGrid($points, $minR, $maxR, $minC, $maxC, $seconds) {
    $grid = [];

    for ($row = $minR; $row <= $maxR; $row++) {
        for ($col = $minC; $col <= $maxC; $col++) {
            $grid[$row][$col] = '.';
        }
    }

    foreach ($points as $point) {
        $row = $point['position']['row'] + $seconds * $point['velocity']['row'];
        $col = $point['position']['col'] + $seconds * $point['velocity']['col'];
        if ($row >= $minR && $row <= $maxR && $col >= $minC && $col <= $maxC) {
            $grid[$row][$col] = '#';
        }
    }

    for ($row = $minR; $row <= $maxR; $row++) {
        for ($col = $minC; $col <= $maxC; $col++) {
            echo $grid[$row][$col];
        }
        echo PHP_EOL;
    }
}


for ($i = 0; $i < 5; $i++) {
    $result = calculateMinMax($points, $i);
    displayGrid($points, $result["minR"], $result["maxR"], $result["minC"], $result["maxC"], $i);
    echo PHP_EOL;
}