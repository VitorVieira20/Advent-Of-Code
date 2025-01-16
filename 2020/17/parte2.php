<?php

$filePath = "17/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$cubes = [];

for ($i = 0; $i < count($lines); $i++) {
    for ($j = 0; $j < strlen($lines[0]); $j++) {
        if ($lines[$i][$j] === '#') {
            $cubes["$i,$j,0,0"] = true;
        }
    }
}

function getNeighbors($x, $y, $z, $w) {
    $neighbors = [];
    for ($i = -1; $i <= 1; $i++) {
        for ($j = -1; $j <= 1; $j++) {
            for ($k = -1; $k <= 1; $k++) {
                for ($l = -1; $l <= 1; $l++) {
                    if (!($i === 0 && $j === 0 && $k === 0 && $l === 0)) {
                        $neighbors[] = ($x + $i) . ',' . ($y + $j) . ',' . ($z + $k) . ',' . ($w + $l);
                    }
                }
            }
        }
    }
    return $neighbors;
}

$cycles = 6;

for ($cycle = 0; $cycle < $cycles; $cycle++) {
    $newCubes = [];
    $toCheck = [];

    foreach ($cubes as $key => $state) {
        [$x, $y, $z, $w] = explode(',', $key);
        $toCheck[$key] = true;
        foreach (getNeighbors($x, $y, $z, $w) as $neighbor) {
            $toCheck[$neighbor] = true;
        }
    }

    foreach ($toCheck as $key => $_) {
        [$x, $y, $z, $w] = explode(',', $key);
        $activeNeighbors = 0;

        foreach (getNeighbors($x, $y, $z, $w) as $neighbor) {
            if (isset($cubes[$neighbor]) && $cubes[$neighbor] === true) {
                $activeNeighbors++;
            }
        }

        if (isset($cubes[$key]) && $cubes[$key] === true) {
            if ($activeNeighbors === 2 || $activeNeighbors === 3) {
                $newCubes[$key] = true;
            }
        } else {
            if ($activeNeighbors === 3) {
                $newCubes[$key] = true;
            }
        }
    }

    $cubes = $newCubes;
}

echo count($cubes) . PHP_EOL;
