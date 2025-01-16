<?php

$filePath = "09/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$grid = [];
$rows = count($lines);
$cols = strlen($lines[0]);

$lows = [];

for ($i = 0; $i < $rows; $i++) {
    for ($j = 0; $j < $cols; $j++) {
        $grid[$i][$j] = $lines[$i][$j];
    }
}

for ($i = 0; $i < $rows; $i++) {
    for ($j = 0; $j < $cols; $j++) {
        $cell = $grid[$i][$j];
        $lower = true;

        foreach ([[0, 1], [0, -1], [1, 0], [-1, 0]] as [$dr, $dc]) {
            $nr = $i + $dr;
            $nc = $j + $dc;

            if (isset($grid[$nr][$nc])) {
                if ($grid[$nr][$nc] <= $cell) {
                    $lower = false;
                    break;
                }
            }
        }

        if ($lower) {
            $lows[] = $cell;
        }
    }
}

echo array_sum($lows) + count($lows) .PHP_EOL;