<?php

$filePath = "12/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$instructions = [];

foreach ($lines as $line) {
    preg_match('/(\w)(\d+)/', $line, $matches);

    $instructions[] = [$matches[1], $matches[2]];
}

$position = [0, 0];
$direction = 1;

$dx = [0, 1, 0, -1];
$dy = [1, 0, -1, 0];

foreach ($instructions as [$instruction, $value]) {
    switch ($instruction) {
        case 'N':
            $position[1] += $value;
            break;
        case 'S':
            $position[1] -= $value;
            break;
        case 'E':
            $position[0] += $value;
            break;
        case 'W':
            $position[0] -= $value;
            break;
        case 'L':
            for ($i = 0; $i < $value / 90; $i++) {
                $direction = ($direction + 3) % 4;
            }
            break;
        case 'R':
            for ($i = 0; $i < $value / 90; $i++) {
                $direction = ($direction + 1) % 4;
            }
            break;
        case 'F':
            $position[0] += $dx[$direction] * $value;
            $position[1] += $dy[$direction] * $value;
            break;
    }
}

echo abs($position[0]) + abs($position[1]) . PHP_EOL;