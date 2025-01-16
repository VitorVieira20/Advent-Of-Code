<?php

$filePath = "10/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$jolts = array_fill(0, 1, 0);

foreach ($lines as $line) {
    $jolts[] = $line;
}

sort($jolts);

$differnces = [0, 1];

for ($i = count($jolts) - 1; $i > 0; $i--) {
    if ($jolts[$i] - $jolts[$i - 1] === 1) {
        $differnces[0] += 1;
    } else {
        $differnces[1] += 1;
    }
}

echo array_product($differnces) . PHP_EOL;