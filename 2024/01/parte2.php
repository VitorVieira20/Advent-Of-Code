<?php

$filePath = "01/input.txt";

function processFile(string $filePath) {
    $left = [];
    $right = [];

    $file = fopen($filePath, 'r');

    if (!file_exists($filePath)) {
        throw new Exception("Error: Unable to open the file.");
    }

    while (($line = fgets($file)) !== false) {
        
        $numbers = explode('   ', $line);

        array_push($left, (int)$numbers[0]);
        array_push($right, (int)$numbers[1]);
        
    }

    fclose($file);

    return [$left, $right];
}

[$left, $right] = processFile($filePath);

$counts = array_count_values($right);

$sum = 0;
for ($i = 0; $i < count($left); $i++) {
    $sum += (isset($counts[$left[$i]])) ? $counts[$left[$i]] * $left[$i] : 0;
}

echo $sum . PHP_EOL;