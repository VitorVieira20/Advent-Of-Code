<?php

$filePath = "03/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$wire1Actions = [];
$wire2Actions = [];

foreach (explode(',', $lines[0]) as $action) {
    preg_match('/(\w)(\d+)/', $action, $matches);

    $wire1Actions[] = [$matches[1], $matches[2]];
}

foreach (explode(',', $lines[1]) as $action) {
    preg_match('/(\w)(\d+)/', $action, $matches);

    $wire2Actions[] = [$matches[1], $matches[2]];
}

[$wire1, $wire2] = wiresPath($wire1Actions, $wire2Actions);

function wiresPath($wire1Actions, $wire2Actions) 
{
    $currR = $currC = 0;
    
    foreach ($wire1Actions as [$direction, $value]) {
        [$dr, $dc] = direction($direction);
    
        for ($i = 0; $i < $value; $i++) {
            $currR += $dr;
            $currC += $dc;
            $wire1["$currR,$currC"] = true;
        }
    }
    
    $currR = $currC = 0;
    
    foreach ($wire2Actions as [$direction, $value]) {
        [$dr, $dc] = direction($direction);
    
        for ($i = 0; $i < $value; $i++) {
            $currR += $dr;
            $currC += $dc;
            $wire2["$currR,$currC"] = true;
        }
    }

    return [$wire1, $wire2];
}

function steps($wire1Actions, $wire2Actions, $intersections) 
{
    $currR = $currC = 0;
    $wire1Intersections = [];
    $steps = 0;
    
    foreach ($wire1Actions as [$direction, $value]) {
        [$dr, $dc] = direction($direction);
    
        for ($i = 0; $i < $value; $i++) {
            $currR += $dr;
            $currC += $dc;
            $steps++;

            if (key_exists("$currR,$currC", $intersections) && !key_exists("$currR,$currC", $wire1Intersections)) {
                $wire1Intersections["$currR,$currC"] = $steps;
            }
        }
    }
    
    $currR = $currC = 0;
    $wire2Intersections = [];
    $steps = 0;
    
    foreach ($wire2Actions as [$direction, $value]) {
        [$dr, $dc] = direction($direction);
    
        for ($i = 0; $i < $value; $i++) {
            $currR += $dr;
            $currC += $dc;
            $steps++;

            if (key_exists("$currR,$currC", $intersections) && !key_exists("$currR,$currC", $wire2Intersections)) {
                $wire2Intersections["$currR,$currC"] = $steps;
            }
        }
    }

    return [$wire1Intersections, $wire2Intersections];
}

function direction($direction) {
    switch ($direction) {
        case 'R': return [0, 1];
        case 'L': return [0, -1];
        case 'U': return [-1, 0];
        case 'D': return [1, 0];
    }
    return [0, 0];
}

$intersections = array_intersect_key($wire1, $wire2);

[$wire1Steps, $wire2Steps] = steps($wire1Actions, $wire2Actions, $intersections);

$sums = [];

foreach ($intersections as $coord => $_) {
    $wire1 = $wire1Steps[$coord];
    $wire2 = $wire2Steps[$coord];
    $sums[] = $wire1 + $wire2;
}

echo min($sums) . PHP_EOL;