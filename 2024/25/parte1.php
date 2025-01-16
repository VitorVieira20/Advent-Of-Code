<?php

$filePath = "25/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$keys = [];
$locks = [];
$grids = [];

$index = 0;

foreach ($lines as $line) {
    if ($line == "") {
        $index++;
    } else {
        $grids[$index][] = str_split($line);
    }
}


foreach ($grids as $grid) {
    getHeights($grid, $keys, $locks);
}

$total = 0;

foreach ($locks as [$lock1, $lock2, $lock3, $lock4, $lock5]) {
    foreach ($keys as [$key1, $key2, $key3, $key4, $key5]) {
        if ($lock1 + $key1 <= 5 && $lock2 + $key2 <= 5 && $lock3 + $key3 <= 5 && $lock4 + $key4 <= 5 && $lock5 + $key5 <= 5 ) {
            $total++;
        }
    }
}

function getHeights($grid, &$keys, &$locks)
{
    if (in_array('#', $grid[0])) {
        $heights = array_fill(0, count($grid[0]), 0);
        for ($i = 1; $i < count($grid); $i++) {
            for ($j = 0; $j < count($grid[0]); $j++) {
                if ($grid[$i][$j] == '#') {
                    $heights[$j]++;
                }
            }
        }

        $locks[] = $heights;
    } else {
        $heights = array_fill(0, count($grid[0]), 0);
        for ($i = 0; $i < count($grid) - 1; $i++) {
            for ($j = 0; $j < count($grid[0]); $j++) {
                if ($grid[$i][$j] == '#') {
                    $heights[$j]++;
                }
            }
        }

        $keys[] = $heights;
    }
}

echo $total . PHP_EOL;