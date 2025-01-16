<?php

$filePath = "03/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$triangles = [];

foreach ($lines as $index => $line) {
    preg_match_all('/\d{1,3}/', $line, $matches);
    
    $triangles[$index] = [$matches[0][0], $matches[0][1], $matches[0][2]];
}

function isValid($triangle) {
    sort($triangle);
    return $triangle[0] + $triangle[1] > $triangle[2];
}

$total = 0;

foreach ($triangles as $triangle) {
    if (isValid($triangle)) {
        $total++;
    }
}

echo $total . PHP_EOL;