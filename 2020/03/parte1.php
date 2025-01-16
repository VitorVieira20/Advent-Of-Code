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

$currR = 0;
$currC = 0;

$dr = 1;
$dc = 3;

$trees = 0;

while ($currR < $rows) {
    if ($grid[$currR][$currC] === '#') {
        $trees++;
    }

    $currR += $dr;
    $currC = ($currC + $dc) % $cols;
}

echo $trees . PHP_EOL;