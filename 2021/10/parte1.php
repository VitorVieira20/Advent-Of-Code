<?php

$filePath = "10/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$matchingPairs = [
    '(' => ')',
    '[' => ']',
    '{' => '}',
    '<' => '>'
];

$errorPoints = [
    ')' => 3,
    ']' => 57,
    '}' => 1197,
    '>' => 25137
];

function findCorruptedCharacter($line, $matchingPairs)
{
    $stack = [];

    for ($i = 0; $i < strlen($line); $i++) {
        $char = $line[$i];

        if (isset($matchingPairs[$char])) {
            $stack[] = $char;
        } elseif (in_array($char, $matchingPairs)) {
            $lastOpen = array_pop($stack);

            if ($matchingPairs[$lastOpen] !== $char) {
                return $char;
            }
        }
    }

    return null;
}

$totalScore = 0;

foreach ($lines as $line) {
    $corruptedChar = findCorruptedCharacter($line, $matchingPairs);

    if ($corruptedChar !== null) {
        $totalScore += $errorPoints[$corruptedChar];
    }
}

echo $totalScore . PHP_EOL;