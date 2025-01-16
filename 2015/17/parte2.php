<?php

$filePath = "17/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$containers = [];

foreach ($lines as $line) {
    $containers[] = $line;
}

function find_combinations($containers, $target, $start = 0, $current = [], &$valid_combinations = []) {
    if ($target == 0) {
        $valid_combinations[] = $current;
        return;
    }
    if ($target < 0 || $start >= count($containers)) {
        return;
    }

    $current[] = $containers[$start];
    find_combinations($containers, $target - $containers[$start], $start + 1, $current, $valid_combinations);

    array_pop($current);
    find_combinations($containers, $target, $start + 1, $current, $valid_combinations);
}

$target_volume = 150;

$valid_combinations = [];
$counts = [];

find_combinations($containers, $target_volume, 0, [], $valid_combinations);

foreach ($valid_combinations as $combo) {
    $counts[] = count($combo);
}

$min =  min($counts);

$total = 0;

foreach ($counts as $count) {
    if ($count == $min) {
        $total++;
    }
}

echo $total . PHP_EOL;