<?php

$filePath = "13/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$data = explode(',', $lines[1]);

$timestamp = 0;
$step = 1;

foreach ($data as $offset => $bus) {
    if ($bus === 'x') {
        continue;
    }

    $bus = (int) $bus;

    while (($timestamp + $offset) % $bus !== 0) {
        $timestamp += $step;
    }

    $step *= $bus;
}

echo $timestamp . PHP_EOL;
