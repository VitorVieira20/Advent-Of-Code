<?php

// If you part 1 code with 400000 rows you will have memory troubles, so in part 2 the code was refactored to prevent this problems

$filePath = "18/input.txt";

$startRow = str_split(file($filePath, FILE_IGNORE_NEW_LINES)[0]);

$size = 40;

$grid = [];
$grid[] = $startRow;

for ($i = 1; $i < $size; $i++) {
    $prevRow = $grid[$i - 1];
    $newRow = [];

    for ($j = 0; $j < count($grid[0]); $j++) {
        $tile = null;
        if ($j == 0) {
            $tile = calcTile('', $prevRow[$j], $prevRow[$j + 1]);
        } elseif ($j == count($grid[0]) - 1) {
            $tile = calcTile($prevRow[$j - 1], $prevRow[$j], '');
        } else {
            $tile = calcTile($prevRow[$j - 1], $prevRow[$j], $prevRow[$j + 1]);
        }

        $newRow[] = $tile;
    }

    $grid[] = $newRow;
}

function calcTile($left, $center, $right)
{
    if (
        ($left == '^' && $center == '^' && $right !== '^') ||
        ($left !== '^' && $center == '^' && $right == '^') ||
        ($left == '^' && $center !== '^' && $right !== '^') ||
        ($left !== '^' && $center !== '^' && $right == '^')
    ) {
        return '^';
    }

    return '.';
}

$total = 0;
for ($i = 0; $i < count($grid); $i++) {
    for ($j = 0; $j < count($grid[0]); $j++) {
        if ($grid[$i][$j] == '.') {
            $total++;
        }
    }

    echo PHP_EOL;
}


echo $total . PHP_EOL;