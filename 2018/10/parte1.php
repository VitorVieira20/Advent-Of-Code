<?php

function calculateBounds($points)
{
    $min_x = PHP_INT_MAX;
    $max_x = PHP_INT_MIN;
    $min_y = PHP_INT_MAX;
    $max_y = PHP_INT_MIN;

    foreach ($points as $point) {
        [$x, $y, $vx, $vy] = $point;
        $min_x = min($min_x, $x);
        $max_x = max($max_x, $x);
        $min_y = min($min_y, $y);
        $max_y = max($max_y, $y);
    }

    return [$min_x, $max_x, $min_y, $max_y];
}

function calculateArea($points)
{
    [$min_x, $max_x, $min_y, $max_y] = calculateBounds($points);
    return ($max_x - $min_x) * ($max_y - $min_y);
}

$filePath = "10/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$points = [];

foreach ($lines as $line) {
    preg_match_all('/-?\d+/', $line, $matches);
    $x = (int)$matches[0][0];
    $y = (int)$matches[0][1];
    $vx = (int)$matches[0][2];
    $vy = (int)$matches[0][3];
    $points[] = [$x, $y, $vx, $vy];
}

$min_area = PHP_INT_MAX;
$best_time = 0;
$max_time = 100000;
$states_before_best = [];
$states_after_best = [];

for ($t = 0; $t < $max_time; $t++) {
    $area = calculateArea($points);

    if ($area < $min_area) {
        $min_area = $area;
        $best_time = $t;
    }

    if ($t == $best_time - 1) {
        $states_before_best = $points;
    }

    if ($t == $best_time + 1) {
        $states_after_best = $points;
    }

    foreach ($points as &$point) {
        $point[0] += $point[2];
        $point[1] += $point[3];
    }
    unset($point);

    if ($area > $min_area && $t > $best_time + 1) {
        break;
    }
}

foreach ($points as &$point) {
    $point[0] -= ($t - $best_time) * $point[2];
    $point[1] -= ($t - $best_time) * $point[3];
}
unset($point);

[$min_x, $max_x, $min_y, $max_y] = calculateBounds($points);

$pointSet = [];
foreach ($points as $point) {
    $pointSet["{$point[0]},{$point[1]}"] = true;
}

$points = [];

foreach ($lines as $line) {
    preg_match('/position=<\s*(-?\d+),\s*(-?\d+)> velocity=<\s*(-?\d+),\s*(-?\d+)>/', $line, $matches);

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

function calculateMinMax($points, $seconds)
{
    $minR = $minC = PHP_INT_MAX;
    $maxR = $maxC = PHP_INT_MIN;

    foreach ($points as $point) {
        $row = $point['position']['row'] + $seconds * $point['velocity']['row'];
        $col = $point['position']['col'] + $seconds * $point['velocity']['col'];

        $minR = min($minR, $row);
        $maxR = max($maxR, $row);
        $minC = min($minC, $col);
        $maxC = max($maxC, $col);
    }

    return [
        'minR' => $minR,
        'maxR' => $maxR,
        'minC' => $minC,
        'maxC' => $maxC
    ];
}

function displayGrid($points, $minR, $maxR, $minC, $maxC, $seconds)
{
    for ($row = $minR; $row <= $maxR; $row++) {
        $line = '';
        for ($col = $minC; $col <= $maxC; $col++) {
            $found = false;
            foreach ($points as $point) {
                $p_row = $point['position']['row'] + $seconds * $point['velocity']['row'];
                $p_col = $point['position']['col'] + $seconds * $point['velocity']['col'];
                if ($p_row === $row && $p_col === $col) {
                    $found = true;
                    break;
                }
            }
            $line .= $found ? '#' : '.';
        }
        echo $line . PHP_EOL;
    }
}

$result = calculateMinMax($points, $best_time);

displayGrid($points, $result["minR"], $result["maxR"], $result["minC"], $result["maxC"], $best_time);
