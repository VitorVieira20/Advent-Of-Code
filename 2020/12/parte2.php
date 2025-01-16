<?php

$filePath = "12/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$instructions = [];

foreach ($lines as $line) {
    preg_match('/(\w)(\d+)/', $line, $matches);

    $instructions[] = [$matches[1], $matches[2]];
}

$ship = [0, 0];
$waypoint = [10, 1];

foreach ($instructions as [$instruction, $value]) {
    switch ($instruction) {
        case 'N':
            $waypoint[1] += $value;
            break;
        case 'S':
            $waypoint[1] -= $value;
            break;
        case 'E':
            $waypoint[0] += $value;
            break;
        case 'W':
            $waypoint[0] -= $value;
            break;
        case 'L':
            for ($i = 0; $i < $value / 90; $i++) {
                $waypoint = [-$waypoint[1], $waypoint[0]];
            }
            break;
        case 'R':
            for ($i = 0; $i < $value / 90; $i++) {
                $waypoint = [$waypoint[1], -$waypoint[0]];
            }
            break;
        case 'F':
            $ship[0] += $waypoint[0] * $value;
            $ship[1] += $waypoint[1] * $value;
            break;
    }
}

echo abs($ship[0]) + abs($ship[1]) . PHP_EOL;