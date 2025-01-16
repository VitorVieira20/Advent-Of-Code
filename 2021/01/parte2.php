<?php 

$filePath = "01/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$total = 0;

for ($i = 0; $i < count($lines) - 3; $i++) {
    $window1 = $lines[$i] + $lines[$i + 1] + $lines[$i + 2];
    $window2 = $lines[$i + 1] + $lines[$i + 2] + $lines[$i + 3];
    if ($window2 > $window1) {
        $total++;
    }
}

echo $total . PHP_EOL;