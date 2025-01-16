<?php

$filePath = "10/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$jolts = array_map('intval', $lines);

$jolts[] = 0;
$jolts[] = max($jolts) + 3;

sort($jolts);

$ways = array_fill(0, count($jolts), 0);

$ways[0] = 1;

for ($i = 1; $i < count($jolts); $i++) {
    for ($j = $i - 1; $j >= 0; $j--) {
        if ($jolts[$i] - $jolts[$j] <= 3) {
            $ways[$i] += $ways[$j];
        } else {
            break;
        }
    }
}

echo $ways[count($jolts) - 1] . PHP_EOL;
