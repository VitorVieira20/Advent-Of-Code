<?php

$filePath = "09/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$grid = [];
$rows = count($lines);
$cols = strlen($lines[0]);

$lows = [];

for ($i = 0; $i < $rows; $i++) {
    for ($j = 0; $j < $cols; $j++) {
        $grid[$i][$j] = (int)$lines[$i][$j];
    }
}

for ($i = 0; $i < $rows; $i++) {
    for ($j = 0; $j < $cols; $j++) {
        $cell = $grid[$i][$j];
        $lower = true;

        foreach ([[0, 1], [0, -1], [1, 0], [-1, 0]] as [$dr, $dc]) {
            $nr = $i + $dr;
            $nc = $j + $dc;

            if (isset($grid[$nr][$nc]) && $grid[$nr][$nc] <= $cell) {
                $lower = false;
                break;
            }
        }

        if ($lower) {
            $lows[] = [$i, $j];
        }
    }
}

function calculateBasinSize($grid, $rows, $cols, $i, $j, &$visited)
{
    if ($i < 0 || $i >= $rows || $j < 0 || $j >= $cols || $visited[$i][$j] || $grid[$i][$j] == 9) {
        return 0;
    }

    $visited[$i][$j] = true;
    $size = 1;

    foreach ([[0, 1], [0, -1], [1, 0], [-1, 0]] as [$dr, $dc]) {
        $size += calculateBasinSize($grid, $rows, $cols, $i + $dr, $j + $dc, $visited);
    }

    return $size;
}

$visited = array_fill(0, $rows, array_fill(0, $cols, false));
$basinSizes = [];

foreach ($lows as [$lowI, $lowJ]) {
    $basinSizes[] = calculateBasinSize($grid, $rows, $cols, $lowI, $lowJ, $visited);
}

rsort($basinSizes);

echo $basinSizes[0] * $basinSizes[1] * $basinSizes[2] . PHP_EOL;