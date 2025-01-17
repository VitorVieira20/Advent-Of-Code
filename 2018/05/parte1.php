<?php

$filePath = "05/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$polymer = $lines[0];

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


echo reducePolymer($polymer) . PHP_EOL;
