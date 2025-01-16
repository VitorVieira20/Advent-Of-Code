<?php

$filePath = '06/input.txt';

// Read lines from the input file
function readFileLines($filePath)
{
    if (!file_exists($filePath)) {
        throw new Exception("Erro: Arquivo não encontrado.");
    }

    $lines = file($filePath, FILE_IGNORE_NEW_LINES);

    return $lines;
}


// Parse times and return an array
function getTimes($lines)
{
    $times = explode("Time:", $lines[0]);
    preg_match_all('/\d{1,4}/', $times[1], $matches);
    $times = $matches[0];

    return $times;
}

// Parse distances and return an array
function getDistances($lines)
{
    $distances = explode("Distance:", $lines[1]);
    preg_match_all('/\d{1,4}/', $distances[1], $matches);
    $distances = $matches[0];

    return $distances;
}

// Reorganize races based on time and distance [$time => $distance]
function getRaces($times, $distances)
{
    $races = [];
    for ($i = 0; $i < count($times); $i++) {
        $races[$times[$i]] = $distances[$i];
    }

    return $races;
}

// Calculate possible ways to set a new record
function getPossibleWays($time, $distance)
{
    $count = 0;
    for ($i = 0; $i <= $time; $i++) {
        if (($i * ($time - $i)) > $distance) {
            $count++;
        }
    }

    return $count;
}

// Join times and distances
// Eg: Times 7  15  30  =>  71530
function joinTimeAndDistanceForPart2($times, $distances)
{
    $timeStr = "";
    foreach ($times as $time) {
        $timeStr .= $time;
    }
    $time =  (int)$timeStr;

    $distanceStr = "";
    foreach ($distances as $distance) {
        $distanceStr .= $distance;
    }
    $distance =  (int)$distanceStr;

    return [$time, $distance];
}

$lines = readFileLines($filePath);

$times = getTimes($lines);

$distances = getDistances($lines);

$races = getRaces($times, $distances);

$mul = 1;

foreach ($races as $time => $distance) {
    $count = getPossibleWays($time, $distance);
    $mul = $mul * $count;
}

echo $mul . PHP_EOL;