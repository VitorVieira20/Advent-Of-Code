<?php

$filePath = "18/input.txt";

$startRow = file($filePath, FILE_IGNORE_NEW_LINES)[0];

$size = 400000;

$currRow = $startRow;

$total = substr_count($currRow, '.');

for ($i = 1; $i < $size; $i++) {
    $newRow = '';
    for ($j = 0; $j < strlen($currRow); $j++) {
        if ($j == 0) {
            [$tile, $count] = calcTile('', $currRow[$j], $currRow[$j + 1]);
        } elseif ($j == strlen($currRow) - 1) {
            [$tile, $count] = calcTile($currRow[$j - 1], $currRow[$j], '');
        } else {
            [$tile, $count] = calcTile($currRow[$j - 1], $currRow[$j], $currRow[$j + 1]);
        }

        $total += $count;
        $newRow .= $tile;
    }

    $currRow = $newRow;
}



function calcTile($left, $center, $right)
{
    $isTrap = ($left == '^' && $center == '^' && $right !== '^') ||
        ($left !== '^' && $center == '^' && $right == '^') ||
        ($left == '^' && $center !== '^' && $right !== '^') ||
        ($left !== '^' && $center !== '^' && $right == '^');

    return $isTrap ? ['^', 0] : ['.', 1];
}

echo $total . PHP_EOL;
