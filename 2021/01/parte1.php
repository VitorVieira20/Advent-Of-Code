<?php 

$filePath = "01/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$total = 0;

for ($i = 1; $i < count($lines); $i++) {
    if ($lines[$i] > $lines[$i - 1]) {
        $total++;
    }
}

echo $total . PHP_EOL;