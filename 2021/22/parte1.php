<?php

$filePath = "22/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$actions = [];

foreach ($lines as $line) {
    preg_match('/(\w+) x=(-?\d+)..(-?\d+),y=(-?\d+)..(-?\d+),z=(-?\d+)..(-?\d+)/', $line, $matches);
    $actions[] = [$matches[1], $matches[2], $matches[3],  $matches[4],  $matches[5],  $matches[6], $matches[7]];
}

$cubes = [];

foreach ($actions as $action) {
    $type = $action[0];
    $minX = $action[1];
    $maxX = $action[2];
    $minY = $action[3];
    $maxY = $action[4];
    $minZ = $action[5];
    $maxZ = $action[6];

    if ($minX >= -50 && $minY >= -50 && $minZ >= -50 && $maxX <= 50 && $maxY <= 50 && $maxZ <= 50) {
        switch ($type) {
            case 'on':
                for ($i = $minX; $i <= $maxX; $i++) {
                    for ($j = $minY; $j <= $maxY; $j++) {
                        for ($k = $minZ; $k <= $maxZ; $k++) {
                            $cubes["$i,$j,$k"] = true;
                        }
                    }
                }

                break;
            case 'off':
                for ($i = $minX; $i <= $maxX; $i++) {
                    for ($j = $minY; $j <= $maxY; $j++) {
                        for ($k = $minZ; $k <= $maxZ; $k++) {
                            $cubes["$i,$j,$k"] = false;
                        }
                    }
                }
                break;
        }
    }
}

$onCubes = array_filter($cubes, function ($value) {
    return $value === true;
});

echo count($onCubes) . PHP_EOL;
