<?php

$filePath = '01/input.txt';

// Verifica se o arquivo existe antes de tentar abri-lo
if (!file_exists($filePath)) {
    throw new Exception("Error: File not found.");
}

$file = fopen($filePath, 'r');

$sum = 0;

// Maps words to digits
$digits = [
    'one' => 1,
    'two' => 2,
    'three' => 3,
    'four' => 4,
    'five' => 5,
    'six' => 6,
    'seven' => 7,
    'eight' => 8,
    'nine' => 9
];

while (($line = fgets($file)) !== false) {
    $line = trim($line); // Remove espaços extras

    preg_match_all('/(\d{1}|one|two|three|four|five|six|seven|eight|nine)/', $line, $matches);

    if (!empty($matches[0])) {
        $first = $matches[0][0];
        $last = $matches[0][count($matches[0]) - 1];

        // If is a words got to digits array and convert string to corresponding digit
        $first = isset($digits[$first]) ? $digits[$first] : (int)$first;
        $last = isset($digits[$last]) ? $digits[$last] : (int)$last;

        $number = (int)("{$first}{$last}");

        $sum += $number;
    }
}

fclose($file);

echo $sum . PHP_EOL;
