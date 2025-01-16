<?php

$filePath = "09/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$rope = array_fill(0, 10, [0, 0]);

$visited = [];

function addVisited($x, $y, &$visited) {
    $key = "$x,$y";
    $visited[$key] = true;
}

addVisited(0, 0, $visited);

$directions = [
    'R' => [0, 1],
    'L' => [0, -1],
    'U' => [-1, 0],
    'D' => [1, 0],
];

function moveTail(&$rope, &$visited) {
    for ($i = 1; $i < count($rope); $i++) {
        $head = $rope[$i - 1];
        $tail = &$rope[$i];

        $dx = $head[0] - $tail[0];
        $dy = $head[1] - $tail[1];

        if (abs($dx) > 1 || abs($dy) > 1) {
            if ($dx > 0) $tail[0]++;
            elseif ($dx < 0) $tail[0]--;

            if ($dy > 0) $tail[1]++;
            elseif ($dy < 0) $tail[1]--;
        }
        
        if ($i == count($rope) - 1) {
            addVisited($tail[0], $tail[1], $visited);
        }
    }
}

foreach ($lines as $line) {
    list($direction, $steps) = explode(" ", $line);
    $steps = (int) $steps;

    for ($i = 0; $i < $steps; $i++) {
        $rope[0][0] += $directions[$direction][0];
        $rope[0][1] += $directions[$direction][1];

        moveTail($rope, $visited);
    }
}

$trueCount = count($visited);

echo $trueCount . PHP_EOL;