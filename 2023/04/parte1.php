<?php

$filePath = '04/input.txt';

function countWinningMacthes($line) {
    $winningNumbers = [];
    $myNumbers = [];
    
    // Get winning numbers
    preg_match_all('/:(.*?)\|/', $line, $matches);
    if (isset($matches[1][0])) {
        $numbers = explode(" ", $matches[1][0]);
        foreach($numbers as $number) {
            if (is_numeric($number)) {
                array_push($winningNumbers, (int)$number);
            }
        }
    }

    // Get my numbers
    preg_match_all('/\|(.*?)$/', $line, $matches);
    if (isset($matches[1][0])) {
        $numbers = explode(" ", $matches[1][0]);
        foreach($numbers as $number) {
            if (is_numeric($number)) {
                array_push($myNumbers, (int)$number);
            }
        }
    }

    $val = count(array_intersect($winningNumbers, $myNumbers));

    return $val;
}

if (!file_exists($filePath)) {
    throw new Exception("Error: Unable to open the file.");
}

$file = fopen($filePath, 'r');

$sum = 0;

while (($line = fgets($file)) !== false) {
    $line = trim($line);

    $val = countWinningMacthes($line);

    if ($val > 0) {
        $points = pow(2, ($val - 1));
        $sum += $points;
    }
}

fclose($file);

echo $sum . PHP_EOL;