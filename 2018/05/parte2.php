<?php

$filePath = "05/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

function reducePolymer($polymer) {
    $stack = [];

    foreach (str_split($polymer) as $char) {
        if (!empty($stack) && abs(ord(end($stack)) - ord($char)) === 32) {
            array_pop($stack);
        } else {
            $stack[] = $char;
        }
    }

    return count($stack);
}

$originalPolymer = $lines[0];
$minLength = PHP_INT_MAX;

for ($i = ord('a'); $i <= ord('z'); $i++) {
    $char1 = chr($i);
    $char2 = chr($i - 32);

    $modifiedPolymer = str_replace([$char1, $char2], '', $originalPolymer);

    $length = reducePolymer($modifiedPolymer);

    $minLength = min($minLength, $length);
}

echo $minLength . PHP_EOL;
