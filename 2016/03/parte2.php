<?php

$filePath = "03/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$triangles1 = [];
$triangles2 = [];
$triangles3 = [];

foreach ($lines as $index => $line) {
    preg_match_all('/\d{1,3}/', $line, $matches);
    
    $triangles1[] = $matches[0][0];
    $triangles2[] = $matches[0][1];
    $triangles3[] = $matches[0][2];
}

function isValid($triangle) {
    sort($triangle);
    return $triangle[0] + $triangle[1] > $triangle[2];
}

$total = 0;


for ($i = 0; $i < count($triangles1); $i += 3) {
    if (isValid([$triangles1[$i], $triangles1[$i + 1], $triangles1[$i + 2]])) {
        $total++;
    }
}

for ($i = 0; $i < count($triangles2); $i += 3) {
    if (isValid([$triangles2[$i], $triangles2[$i + 1], $triangles2[$i + 2]])) {
        $total++;
    }
}

for ($i = 0; $i < count($triangles3); $i += 3) {
    if (isValid([$triangles3[$i], $triangles3[$i + 1], $triangles3[$i + 2]])) {
        $total++;
    }
}


echo $total . PHP_EOL;