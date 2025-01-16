<?php

$filePath = "17/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$containers = [];

foreach ($lines as $line) {
    $containers[] = $line;
}

function count_combinations($containers, $target, $start = 0) {
    if ($target == 0) {
        return 1;
    }

    if ($target < 0 || $start >= count($containers)) {
        return 0;
    }

    $include = count_combinations($containers, $target - $containers[$start], $start + 1);

    $exclude = count_combinations($containers, $target, $start + 1);

    return $include + $exclude;
}

$target_volume = 150;

echo count_combinations($containers, $target_volume) . PHP_EOL;
