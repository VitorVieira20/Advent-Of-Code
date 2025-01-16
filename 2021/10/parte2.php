<?php

$filePath = "10/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$matchingPairs = [
    '(' => ')',
    '[' => ']',
    '{' => '}',
    '<' => '>'
];

$autocompletePoints = [
    ')' => 1,
    ']' => 2,
    '}' => 3,
    '>' => 4
];

function findIncompleteStack($line, $matchingPairs)
{
    $stack = [];

    for ($i = 0; $i < strlen($line); $i++) {
        $char = $line[$i];

        if (isset($matchingPairs[$char])) {
            $stack[] = $char;
        } elseif (in_array($char, $matchingPairs)) {
            $lastOpen = array_pop($stack);

            if ($matchingPairs[$lastOpen] !== $char) {
                return null;
            }
        }
    }

    return $stack;
}

function calculateAutocompleteScore($stack, $matchingPairs, $autocompletePoints)
{
    $score = 0;

    while (!empty($stack)) {
        $lastOpen = array_pop($stack);
        $closingChar = $matchingPairs[$lastOpen];
        $score = $score * 5 + $autocompletePoints[$closingChar];
    }

    return $score;
}

$completionScores = [];

foreach ($lines as $line) {
    $stack = findIncompleteStack($line, $matchingPairs);

    if ($stack !== null) {
        $completionScores[] = calculateAutocompleteScore($stack, $matchingPairs, $autocompletePoints);
    }
}

sort($completionScores);
$middleScore = $completionScores[floor(count($completionScores) / 2)];

echo $middleScore . PHP_EOL;