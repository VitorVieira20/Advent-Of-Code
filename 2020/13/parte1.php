<?php

$filePath = "13/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$start = $lines[0];
$data = explode(',', $lines[1]);

$inService = [];

foreach ($data as $bus) {
    if ($bus !== 'x') {
        $inService[] = $bus;
    }
}

$times = [];

foreach ($inService as $bus) {
    $time = 0;
    while ($time < $start) {
        $time += $bus;
    }

    $times[$time - $start] = ($time - $start) * $bus;
}

$minKey = min(array_keys($times));

echo $times[$minKey] . PHP_EOL;