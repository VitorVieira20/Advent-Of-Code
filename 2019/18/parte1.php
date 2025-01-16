<?php

$filePath = "18/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$map = [];
$start = null;
$keys = [];
$doors = [];

foreach ($lines as $y => $line) {
    $row = str_split($line);
    foreach ($row as $x => $char) {
        if ($char === '@') {
            $start = [$x, $y];
        } elseif (ctype_lower($char)) {
            $keys[$char] = [$x, $y];
        } elseif (ctype_upper($char)) {
            $doors[$char] = [$x, $y];
        }
    }
    $map[] = $row;
}


$steps = bfs($map, $start, $keys);

echo $steps . PHP_EOL;

function bfs($map, $start, $keys)
{
    $queue = [[
        'pos' => $start,
        'steps' => 0,
        'collectedKeys' => 0,
    ]];
    $visited = [];

    $allKeysBitmask = (1 << count($keys)) - 1;
    $directions = [[0, -1], [0, 1], [-1, 0], [1, 0]];

    while (!empty($queue)) {
        $current = array_shift($queue);
        [$x, $y] = $current['pos'];
        $steps = $current['steps'];
        $collectedKeys = $current['collectedKeys'];

        $state = "$x,$y,$collectedKeys";
        if (isset($visited[$state])) {
            continue;
        }
        $visited[$state] = true;


        if ($collectedKeys === $allKeysBitmask) {
            return $steps;
        }

        foreach ($directions as [$dx, $dy]) {
            $nx = $x + $dx;
            $ny = $y + $dy;

            if (!isset($map[$ny][$nx]) || $map[$ny][$nx] === '#') {
                continue;
            }

            $cell = $map[$ny][$nx];

            if (ctype_upper($cell) && !($collectedKeys & (1 << (ord(strtolower($cell)) - ord('a'))))) {
                continue;
            }

            $newKeys = $collectedKeys;
            if (ctype_lower($cell)) {
                $newKeys |= (1 << (ord($cell) - ord('a')));
            }

            $queue[] = [
                'pos' => [$nx, $ny],
                'steps' => $steps + 1,
                'collectedKeys' => $newKeys,
            ];
        }
    }

    return -1;
}
