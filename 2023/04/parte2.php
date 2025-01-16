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

$N = [];

$i = 0;
while (($line = fgets($file)) !== false) {
    $line = trim($line);
    
    if (!isset($N[$i])) {
        $N[$i] = 0;
    }
    $N[$i] += 1;


    $val = countWinningMacthes($line);
    
    for ($j = 0; $j < $val; $j++) {
        $nextIndex = $i + 1 + $j;
        if (!isset($N[$nextIndex])) {
            $N[$nextIndex] = 0;
        }
        $N[$nextIndex] += $N[$i];
    }

    $sum = array_sum($N);

    $i++;
}

fclose($file);

echo $sum . PHP_EOL;

