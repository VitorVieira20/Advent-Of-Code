<?php

function manhattan_distance($point1, $point2) {
    $distance = 0;
    foreach ($point1 as $i => $coord) {
        $distance += abs($coord - $point2[$i]);
    }
    return $distance;
}

function dfs($point, &$graph, &$visited) {
    $visited[$point] = true;
    if (isset($graph[$point])) {
        foreach ($graph[$point] as $neighbor) {
            if (!isset($visited[$neighbor])) {
                dfs($neighbor, $graph, $visited);
            }
        }
    }
}

function find_constellations($input) {
    $points = [];
    foreach ($input as $line) {
        $points[] = array_map('intval', explode(",", trim($line)));
    }

    $graph = [];
    
    for ($i = 0; $i < count($points); $i++) {
        for ($j = $i + 1; $j < count($points); $j++) {
            if (manhattan_distance($points[$i], $points[$j]) <= 3) {
                $graph[$i][] = $j;
                $graph[$j][] = $i;
            }
        }
    }

    $visited = [];
    $constellations = 0;

    foreach (array_keys($points) as $point) {
        if (!isset($visited[$point])) {
            dfs($point, $graph, $visited);
            $constellations++;
        }
    }

    return $constellations;
}

$filePath = "25/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

echo find_constellations($lines) . PHP_EOL;
