<?php

$grid = array_map('str_split', file("20/input.txt", FILE_IGNORE_NEW_LINES));

$rows = count($grid);
$cols = count($grid[0]);

$start = null;
for ($r = 0; $r < $rows; $r++) {
    for ($c = 0; $c < $cols; $c++) {
        if ($grid[$r][$c] === "S") {
            $start = [$r, $c];
            break 2;
        }
    }
}

$dists = array_fill(0, $rows, array_fill(0, $cols, -1));
$dists[$start[0]][$start[1]] = 0;

$queue = new SplQueue();
$queue->enqueue($start);

while (!$queue->isEmpty()) {
    [$r, $c] = $queue->dequeue();

    if ($grid[$r][$c] === "E") {
        break;
    }

    foreach ([[$r + 1, $c], [$r - 1, $c], [$r, $c + 1], [$r, $c - 1]] as [$nr, $nc]) {
        if ($nr >= 0 && $nc >= 0 && $nr < $rows && $nc < $cols && $grid[$nr][$nc] !== "#" && $dists[$nr][$nc] === -1) {
            $dists[$nr][$nc] = $dists[$r][$c] + 1;
            $queue->enqueue([$nr, $nc]);
        }
    }
}

$count = 0;
for ($r = 0; $r < $rows; $r++) {
    for ($c = 0; $c < $cols; $c++) {
        if ($grid[$r][$c] === "#") {
            continue;
        }

        foreach ([[$r + 2, $c], [$r + 1, $c + 1], [$r, $c + 2], [$r - 1, $c + 1], [$r - 2, $c], [$r - 1, $c - 1], [$r, $c - 2], [$r + 1, $c - 1]] as [$nr, $nc]) {
            if ($nr >= 0 && $nc >= 0 && $nr < $rows && $nc < $cols && $grid[$nr][$nc] !== "#" && $dists[$nr][$nc] !== -1) {
                if ($dists[$r][$c] - $dists[$nr][$nc] >= 102) {
                    $count++;
                }
            }
        }
    }
}

echo $count . PHP_EOL;
