<?php

$filePath = "24/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$instructions = [];
$tiles = [];

foreach ($lines as $index => $line) {
    $pointer = 0;

    while ($pointer < strlen($line)) {
        if ($line[$pointer] === 'n' || $line[$pointer] === 's') {
            $instructions[$index][] = $line[$pointer] . $line[$pointer + 1];
            $pointer += 2;
        } else {
            $instructions[$index][] = $line[$pointer];
            $pointer += 1;
        }
    }
}

foreach ($instructions as $instruction) {
    $start = [0, 0, 0];

    foreach ($instruction as $action) {
        switch ($action) {
            case 'e':
                $start[0] += 1;
                $start[1] -= 1;
                break;
            case 'w':
                $start[0] -= 1;
                $start[1] += 1;
                break;
            case 'se':
                $start[1] -= 1;
                $start[2] += 1;
                break;
            case 'sw':
                $start[0] -= 1;
                $start[2] += 1;
                break;
            case 'ne':
                $start[0] += 1;
                $start[2] -= 1;
                break;
            case 'nw':
                $start[1] += 1;
                $start[2] -= 1;
                break;
        }
    }

    $key = implode(',', $start);

    if (isset($tiles[$key])) {
        unset($tiles[$key]);
    } else {
        $tiles[$key] = true;
    }
}

$times = 100;

for ($i = 0; $i < $times; $i++) {
    $newTiles = [];
    $check = [];

    foreach ($tiles as $key => $state) {
        [$x, $y, $z] = explode(',', $key);
        $check[$key] = true;

        foreach ([[1, -1, 0], [0, -1, 1], [-1, 0, 1], [-1, 1, 0], [0, 1, -1], [1, 0, -1]] as [$dx, $dy, $dz]) {
            $nkey = ($x + $dx) . ',' . ($y + $dy) . ',' . ($z + $dz);
            $check[$nkey] = true;
        }
    }

    foreach ($check as $key => $value) {
        [$x, $y, $z] = explode(',', $key);
        $neighbors = 0;

        foreach ([[1, -1, 0], [0, -1, 1], [-1, 0, 1], [-1, 1, 0], [0, 1, -1], [1, 0, -1]] as [$dx, $dy, $dz]) {
            $nkey = ($x + $dx) . ',' . ($y + $dy) . ',' . ($z + $dz);
            if (isset($tiles[$nkey])) {
                $neighbors++;
            }
        }

        if (isset($tiles[$key]) && ($neighbors === 1 || $neighbors === 2)) {
            $newTiles[$key] = true;
        } elseif (!isset($tiles[$key]) && $neighbors === 2) {
            $newTiles[$key] = true;
        }
    }

    $tiles = $newTiles;
}

echo count($tiles) . PHP_EOL;