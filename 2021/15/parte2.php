<?php

$filePath = "15/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$grid = [];
foreach ($lines as $index => $line) {
    $grid[$index] = array_map('intval', str_split($line));
}

$grid = amplifyGrid($grid);

$rows = count($grid);
$cols = count($grid[0]);

$risks = array_fill(0, $rows, array_fill(0, $cols, PHP_INT_MAX));
$risks[0][0] = 0;

$priorityQueue = new SplPriorityQueue();
$priorityQueue->insert([0, 0], 0);

while (!$priorityQueue->isEmpty()) {
    [$currR, $currC] = $priorityQueue->extract();

    if ($currR === $rows - 1 && $currC === $cols - 1) {
        echo $risks[$currR][$currC] . PHP_EOL;
        break;
    }

    foreach ([[0, 1], [0, -1], [1, 0], [-1, 0]] as [$dr, $dc]) {
        $nr = $currR + $dr;
        $nc = $currC + $dc;

        if ($nr >= 0 && $nr < $rows && $nc >= 0 && $nc < $cols) {
            $newRisk = $risks[$currR][$currC] + $grid[$nr][$nc];

            if ($newRisk < $risks[$nr][$nc]) {
                $risks[$nr][$nc] = $newRisk;
                $priorityQueue->insert([$nr, $nc], -$newRisk);
            }
        }
    }
}

function amplifyGrid($grid) {
    $rows = count($grid);
    $cols = count($grid[0]);

    $amplifiedGrid = [];

    for ($tileRow = 0; $tileRow < 5; $tileRow++) {
        for ($tileCol = 0; $tileCol < 5; $tileCol++) {
            for ($i = 0; $i < $rows; $i++) {
                for ($j = 0; $j < $cols; $j++) {
                    $newRisk = ($grid[$i][$j] + $tileRow + $tileCol - 1) % 9 + 1;

                    $amplifiedGrid[$tileRow * $rows + $i][$tileCol * $cols + $j] = $newRisk;
                }
            }
        }
    }

    return $amplifiedGrid;
}

