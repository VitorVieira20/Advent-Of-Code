<?php

$filePath = "03/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$grid = [];

foreach ($lines as $r => $row) {
    $row = str_split($row);
    foreach ($row as $c => $cell) {
        $grid[$r][$c] = $cell;
    }
}

$rows = count($grid);
$cols = count($grid[0]);

$slopes = [[1, 1], [1, 3], [1, 5], [1, 7], [2, 1]];

$trees = [];

foreach ($slopes as [$dr, $dc]) {
    $currR = 0;
    $currC = 0;
    $count = 0;

    while ($currR < $rows) {
        if ($grid[$currR][$currC] === '#') {
            $count++;
        }

        $currR += $dr;
        $currC = ($currC + $dc) % $cols;
    }

    $trees[] = $count;
}

echo array_product($trees) . PHP_EOL;
