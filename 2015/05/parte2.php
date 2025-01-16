<?php

$filePath = "05/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

function hasRepeatingPair($string) {
    $length = strlen($string);

    for ($i = 0; $i < $length - 1; $i++) {
        $pair = $string[$i] . $string[$i + 1];

        if (strpos($string, $pair, $i + 2) !== false) {
            return true;
        }
    }

    return false;
}

function hasOneBetween($string) {
    $chars = str_split($string);

    for ($i = 0; $i < count($chars) - 2; $i++) {
        if ($chars[$i] === $chars[$i + 2]) {
            return true;
        }
    }

    return false;
}

function isNiceString($string) {
    return hasRepeatingPair($string) && hasOneBetween($string);
}

$niceCount = 0;

foreach ($lines as $line) {
    if (isNiceString($line)) {
        $niceCount++;
    }
}

echo $niceCount . PHP_EOL;