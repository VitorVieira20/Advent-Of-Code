<?php

$filePath = "23/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$bots = [];
$strongest = ["x" => 0, "y" => 0, "z" => 0, "radius" => PHP_INT_MIN];

foreach ($lines as $line) {
    preg_match('/pos=<(-?\d+),(-?\d+),(-?\d+)>, r=(\d+)/', $line, $matches);

    $bots[] = ["x" => (int)$matches[1], "y" => (int)$matches[2], "z" => (int)$matches[3], "radius" => (int)$matches[4]];

    if ((int)$matches[4] > $strongest["radius"]) {
        $strongest = ["x" => (int)$matches[1], "y" => (int)$matches[2], "z" => (int)$matches[3], "radius" => (int)$matches[4]];
    }
}

$total = 0;

function manhattanDistance($x1, $x2, $y1, $y2, $z1, $z2)
{
    return abs($x1 - $x2) + abs($y1 - $y2) + abs($z1 - $z2);
}

foreach ($bots as $bot) {
    $x = $bot["x"];
    $y = $bot["y"];
    $z = $bot["z"];

    if (manhattanDistance($x, $strongest["x"], $y, $strongest["y"], $z, $strongest["z"]) <= $strongest["radius"]) {
        $total++;
    }
}

echo $total . PHP_EOL;
