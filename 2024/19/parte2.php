<?php

$filePath = "19/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$patterns = [];

$patterns = explode(", ", $lines[0]);
$designs = array_slice($lines, 2);

function countWaysToCreateDesign($design, $patterns, &$memo) {
    if (isset($memo[$design])) {
        return $memo[$design];
    }

    if ($design === "") {
        return 1;
    }

    $ways = 0;

    foreach ($patterns as $pattern) {
        if (str_starts_with($design, $pattern)) {
            $remainingDesign = substr($design, strlen($pattern));
            $ways += countWaysToCreateDesign($remainingDesign, $patterns, $memo);
        }
    }

    return $memo[$design] = $ways;
}

$results = [];
$memo = [];

foreach ($designs as $design) {
    $results[$design] = countWaysToCreateDesign($design, $patterns, $memo);
}

$total = 0;

foreach ($results as $design => $ways) {
   $total += $ways;
}

echo $total . PHP_EOL;