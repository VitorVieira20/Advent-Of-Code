<?php

$filePath = "18/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$size = 71;
$map = array_fill(0, $size, array_fill(0, $size, '.'));

$coords = [];
foreach ($lines as $line) {
    [$c, $r] = explode(',', $line);
    $coords[] = [(int)$c, (int)$r];
}

function bfs($map, $start, $end, $size)
{
    $directions = [[0, 1], [1, 0], [0, -1], [-1, 0]];
    $queue = new SplQueue();
    $queue->enqueue([$start[0], $start[1]]);
    $visited = [];

    while (!$queue->isEmpty()) {
        [$x, $y] = $queue->dequeue();

        if ($x == $end[0] && $y == $end[1]) {
            return true;
        }

        $visited["$x,$y"] = true;

        foreach ($directions as [$dx, $dy]) {
            $nx = $x + $dx;
            $ny = $y + $dy;

            if ($nx >= 0 && $ny >= 0 && $nx < $size && $ny < $size && $map[$nx][$ny] === '.' && !isset($visited["$nx,$ny"])) {
                $queue->enqueue([$nx, $ny]);
                $visited["$nx,$ny"] = true;
            }
        }
    }

    return false;
}

$start = [0, 0];
$end = [$size - 1, $size - 1];

foreach ($coords as $index => [$c, $r]) {
    $map[$r][$c] = '#'; 

    if (!bfs($map, $start, $end, $size)) {
        echo "$c,$r" . PHP_EOL;
        exit;
    }
}
