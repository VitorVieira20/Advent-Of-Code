<?php

$filePath = "11/input.txt";

$input = trim(file_get_contents($filePath));

$steps = explode(",", $input);

$x = 0;
$y = 0;
$z = 0;

$maxDistance = 0;

$directions = [
    "n" => [0, 1, -1],
    "ne" => [1, 0, -1],
    "se" => [1, -1, 0],
    "s" => [0, -1, 1],
    "sw" => [-1, 0, 1],
    "nw" => [-1, 1, 0],
];

foreach ($steps as $step) {
    [$dx, $dy, $dz] = $directions[$step];
    $x += $dx;
    $y += $dy;
    $z += $dz;

    $currentDistance = distance($x, $y, $z);
    $maxDistance = max($maxDistance, $currentDistance);
}

function distance($x, $y, $z)
{
    return (abs($x) + abs($y) + abs($z)) / 2;
}


echo $maxDistance . PHP_EOL;
