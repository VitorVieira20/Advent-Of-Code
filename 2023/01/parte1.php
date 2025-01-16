<?php

$filePath = '01/input.txt';

if (!file_exists($filePath)) {
    throw new Exception("Error: Unable to open the file.");
}

$file = fopen($filePath, 'r');

$sum = 0;
while (($line = fgets($file)) !== false) {
    
    $line = trim($line);
    
    // Find all numbers in each line
    preg_match_all('/\\d{1}/', $line, $matches);

    if (!empty($matches[0])) {

        // Concatenate first and last
        $number = $matches[0][0].$matches[0][count($matches[0]) - 1];
        $sum += $number;
    }

}

fclose($file);

echo $sum . PHP_EOL;
