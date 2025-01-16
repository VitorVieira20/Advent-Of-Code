<?php

$filePath = "16/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$input = $lines[0];

$offset = intval(substr($input, 0, 7));

$totalLength = strlen($input) * 10000;

$relevantLength = $totalLength - $offset;
$inputLength = strlen($input);

$inputRelevant = [];
for ($i = $offset; $i < $totalLength; $i++) {
    $inputRelevant[] = $input[$i % $inputLength];
}

$phases = 100;
for ($phase = 0; $phase < $phases; $phase++) {
    $sum = 0;
    for ($i = $relevantLength - 1; $i >= 0; $i--) {
        $sum += $inputRelevant[$i];
        $inputRelevant[$i] = abs($sum) % 10;
    }
}

$result = implode('', array_slice($inputRelevant, 0, 8));

echo $result . PHP_EOL;