<?php

function clamp($minValue, $maxValue, $value) {
    return max($minValue, min($value, $maxValue));
}

function coordinate($n) {
    if ($n == 0) {
        return [0, 0];
    }

    $base = floor((sqrt(4 * $n - 3) - 5) / 4) + 1;
    $rest = $n - (6 * $base + 8 * (($base - 1) * $base) / 2);

    $rightUp = 2 * $base + 1;
    $leftDown = $rightUp + 1;

    $right = clamp(0, $rightUp, $rest);
    $up = clamp(0, $rightUp, $rest - $rightUp);
    $left = clamp(0, $leftDown, $rest - $rightUp - $rightUp);
    $down = clamp(0, $leftDown, $rest - $rightUp - $rightUp - $leftDown);

    return [
        -$base + $right - $left,
        $base + $down - $up
    ];
}

function solve($n) {
    $coords = coordinate($n - 1);
    return abs($coords[0]) + abs($coords[1]);
}

$input = 265149;
echo solve($input) . PHP_EOL;