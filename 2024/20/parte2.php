<?php

function readGrid($file) {
    $grid = [];
    $lines = file($file, FILE_IGNORE_NEW_LINES);
    
    foreach ($lines as $line) {
        $grid[] = str_split($line);
    }
    
    return $grid;
}

function bfs($grid, $startX, $startY, $n, $m) {
    $q = new SplQueue();
    $q->enqueue([$startX, $startY, 0]);
    $distances = [];
    $distances["$startX,$startY"] = 0;

    $directions = [[1, 0], [0, 1], [-1, 0], [0, -1]];

    while (!$q->isEmpty()) {
        list($x, $y, $score) = $q->dequeue();

        foreach ($directions as $direction) {
            $dx = $direction[0];
            $dy = $direction[1];
            $nx = $x + $dx;
            $ny = $y + $dy;

            if ($nx >= 0 && $nx < $n && $ny >= 0 && $ny < $m && $grid[$nx][$ny] != '#' && !isset($distances["$nx,$ny"])) {
                $q->enqueue([$nx, $ny, $score + 1]);
                $distances["$nx,$ny"] = $score + 1;
            }
        }
    }

    return $distances;
}

$grid = readGrid("20/input.txt");
$n = count($grid);
$m = count($grid[0]);

for ($i = 0; $i < $n; $i++) {
    for ($j = 0; $j < $m; $j++) {
        if ($grid[$i][$j] == "S") {
            $sx = $i;
            $sy = $j;
        }
        if ($grid[$i][$j] == "E") {
            $ex = $i;
            $ey = $j;
        }
    }
}

$from_s = bfs($grid, $sx, $sy, $n, $m);
$from_e = bfs($grid, $ex, $ey, $n, $m);

$target = $from_s["$ex,$ey"] - 100;

$result = 0;
foreach ($from_s as $start_key => $start) {
    list($y1, $x1) = explode(',', $start_key);
    foreach ($from_e as $end_key => $end) {
        list($y2, $x2) = explode(',', $end_key);
        $dist = abs($y2 - $y1) + abs($x2 - $x1);
        if ($dist <= 20 && $start + $dist + $end <= $target) {
            $result++;
        }
    }
}

echo $result . PHP_EOL;