<?php

$filePath = "18/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$size = 71;
$map = array_fill(0, $size, array_fill(0, $size, '.'));

$n = 1024;

for ($i = 0; $i < $n; $i++) {
    [$c, $r] = explode(',', $lines[$i]);
    $map[$r][$c] = '#';
}

function bfs($map, $start, $end, $size)
{
    $directions = [[0, 1], [1, 0], [0, -1], [-1, 0]];
    $queue = new SplQueue();
    $queue->enqueue([$start[0], $start[1], 0]);
    $visited = [];

    while (!$queue->isEmpty()) {
        [$x, $y, $steps] = $queue->dequeue();

        if ($x == $end[0] && $y == $end[1]) {
            return $steps;
        }

        $visited["$x,$y"] = true;

        foreach ($directions as [$dx, $dy]) {
            $nx = $x + $dx;
            $ny = $y + $dy;

            if ($nx >= 0 && $ny >= 0 && $nx < $size && $ny < $size && $map[$nx][$ny] === '.' && !isset($visited["$nx,$ny"])) {
                $queue->enqueue([$nx, $ny, $steps + 1]);
                $visited["$nx,$ny"] = true;
            }
        }
    }

    return -1;
}

$start = [0, 0];
$end = [$size - 1, $size - 1];

$minSteps = bfs($map, $start, $end, $size);

echo $minSteps . PHP_EOL;
