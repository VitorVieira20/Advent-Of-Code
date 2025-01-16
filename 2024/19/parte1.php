<?php

$filePath = "19/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$patterns = [];

$patterns = explode(", ", $lines[0]);
$designs = array_slice($lines, 2);

function canCreateDesign($design, $patterns, &$memo) {
    if (isset($memo[$design])) {
        return $memo[$design];
    }

    if ($design === "") {
        return true;
    }

    foreach ($patterns as $pattern) {
        if (str_starts_with($design, $pattern)) {
            $remainingDesign = substr($design, strlen($pattern));
            if (canCreateDesign($remainingDesign, $patterns, $memo)) {
                return $memo[$design] = true;
            }
        }
    }

    return $memo[$design] = false;
}

$possibleCount = 0;
$memo = [];

foreach ($designs as $design) {
    if (canCreateDesign($design, $patterns, $memo)) {
        $possibleCount++;
    }
}

echo $possibleCount . PHP_EOL;