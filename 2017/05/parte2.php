<?php

$filePath = "05/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$pointer = 0;
$steps = 0;

while ($pointer < count($lines)) {
    $i = $pointer;
    $pointer += $lines[$pointer];
    if ($lines[$i] < 3) {
        $lines[$i] += 1;
    } else {
        $lines[$i] -= 1;
    }
    
    $steps++;
}

echo $steps . PHP_EOL;