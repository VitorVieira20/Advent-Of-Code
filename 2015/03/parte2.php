<?php

$filePath = "03/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$directions = str_split($lines[0]);

$positions = [
    'santa' => ['r' => 0, 'c' => 0],
    'robot' => ['r' => 0, 'c' => 0],
];

$visited = ["0,0" => true];

function move(&$pos, $direction) {
    switch ($direction) {
        case '>': $pos['c']++; break;
        case '<': $pos['c']--; break;
        case '^': $pos['r']--; break;
        case 'v': $pos['r']++; break;
    }
}

foreach ($directions as $index => $direction) {
    $current = ($index % 2 === 0) ? 'santa' : 'robot';

    move($positions[$current], $direction);

    $key = "{$positions[$current]['r']},{$positions[$current]['c']}";
    $visited[$key] = true;
}

echo count($visited) . PHP_EOL;