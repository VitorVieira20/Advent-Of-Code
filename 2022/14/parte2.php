<?php

$filePath = "14/input.txt";
$lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$paths = [];
foreach ($lines as $index => $line) {
    $cords = explode(" -> ", $line);
    foreach ($cords as $cord) {
        [$col, $row] = explode(",", $cord);
        $paths[$index][] = [(int)$col, (int)$row];
    }
}

$minCol = $minRow = PHP_INT_MAX;
$maxCol = $maxRow = PHP_INT_MIN;

foreach ($paths as $path) {
    foreach ($path as [$col, $row]) {
        $minCol = min($minCol, $col);
        $maxCol = max($maxCol, $col);
        $minRow = min($minRow, $row);
        $maxRow = max($maxRow, $row);
    }
}

$minCol -= 200;
$maxCol += 200;
$maxRow += 2;

$map = array_fill(0, $maxRow + 1, array_fill($minCol, $maxCol - $minCol + 100, '.'));

foreach ($paths as $path) {
    for ($i = 1; $i < count($path); $i++) {
        [$startCol, $startRow] = $path[$i - 1];
        [$endCol, $endRow] = $path[$i];

        if ($startCol === $endCol) {
            $range = range($startRow, $endRow);
            foreach ($range as $row) {
                $map[$row][$startCol] = '#';
            }
        } elseif ($startRow === $endRow) {
            $range = range($startCol, $endCol);
            foreach ($range as $col) {
                $map[$startRow][$col] = '#';
            }
        }
    }
}

foreach (range($minCol, $maxCol) as $col) {
    $map[$maxRow][$col] = '#';
}

$sourceCol = 500;
$sourceRow = 0;
$map[$sourceRow][$sourceCol] = '+';

function simulateSand(&$map, $sourceCol, $sourceRow, $minCol, $maxCol, $maxRow)
{
    $restedSand = 0;

    while (true) {
        $sandCol = $sourceCol;
        $sandRow = $sourceRow;

        while (true) {
            if ($map[$sandRow][$sandCol] === 'o') {
                return $restedSand;
            }

            if ($map[$sandRow + 1][$sandCol] === '.') {
                $sandRow++;
            } elseif ($map[$sandRow + 1][$sandCol - 1] === '.') {
                $sandRow++;
                $sandCol--;
            } elseif ($map[$sandRow + 1][$sandCol + 1] === '.') {
                $sandRow++;
                $sandCol++;
            } else {
                $map[$sandRow][$sandCol] = 'o';
                $restedSand++;
                break;
            }
        }
    }
}

$result = simulateSand($map, $sourceCol, $sourceRow, $minCol, $maxCol, $maxRow);

function printMap($map)
{
    foreach ($map as $row) {
        echo implode('', $row) . PHP_EOL;
    }
}

echo $result . PHP_EOL;