<?php


$filePath = '03/input.txt';

if (!file_exists($filePath)) {
    throw new Exception("Error: Unable to open the file.");
}

$file = fopen($filePath, 'r');

$sum = 0;

while (($line = fgets($file)) !== false) {

    // For each line see what muls correspond to regex nd store them in matches
    preg_match_all('/mul\((\d{1,3}),\s*(\d{1,3})\)/', $line, $matches);


    // For each mul perform the multiplication and add that to sum
    for ($i = 0; $i < count($matches[0]); $i++) {
        $sum += $matches[1][$i] * $matches[2][$i];
    }
}

fclose($file);

echo $sum . PHP_EOL;