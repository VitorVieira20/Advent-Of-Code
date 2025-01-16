<?php

$filePath = "20/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$algorithm = str_split(array_shift($lines));

$grid = [];

foreach ($lines as $index => $line) {
    $grid[$index] = str_split($line);
}

$enhancing = 50;

$infinitePixel = '.';

for ($step = 0; $step < $enhancing; $step++) {
    $grid = enhance($grid, $algorithm, $infinitePixel);
    $infinitePixel = $infinitePixel === '.' ? $algorithm[0] : $algorithm[511];
}

function enhance($grid, $algorithm, $infinitePixel) {
    $newGrid = [];
    $rows = count($grid);
    $cols = count($grid[0]);

    $extendedGrid = [];
    for ($r = -1; $r <= $rows; $r++) {
        $extendedGrid[$r] = [];
        for ($c = -1; $c <= $cols; $c++) {
            $extendedGrid[$r][$c] = $grid[$r][$c] ?? $infinitePixel;
        }
    }

    for ($r = -1; $r <= $rows; $r++) {
        $newGrid[$r + 1] = [];
        for ($c = -1; $c <= $cols; $c++) {
            $newGrid[$r + 1][$c + 1] = output($extendedGrid, $r, $c, $algorithm, $infinitePixel);
        }
    }

    return $newGrid;
}

function output($grid, $r, $c, $algorithm, $infinitePixel) {
    $bin = '';
    foreach ([[-1, -1], [-1, 0], [-1 ,1], [0, -1], [0, 0], [0, 1], [1, -1], [1, 0], [1, 1]] as [$dr, $dc]) {
        $nr = $r + $dr;
        $nc = $c + $dc;

        if (!isset($grid[$nr][$nc])) {
            $bin .= $infinitePixel === '.' ? '0' : '1';
        } else {
            $bin .= $grid[$nr][$nc] === '#' ? '1' : '0';
        }
    }

    $dec = bindec($bin);
    return $algorithm[$dec];
}

$total = 0;

foreach ($grid as $row) {
    foreach ($row as $pixel) {
        if ($pixel === '#') {
            $total++;
        }
    }
}

echo $total . PHP_EOL;