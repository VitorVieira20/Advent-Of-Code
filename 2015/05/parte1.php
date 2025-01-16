<?php

$filePath = "05/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

function hasThreeVowels($string) {
    $count = 0;

    foreach (str_split($string) as $char) {
        if (in_array($char, ['a', 'e', 'i', 'o', 'u'])) {
            $count++;
        }

        if ($count >= 3) {
            return true;
        }
    }

    return false;
}

function hasTwiceInRow($string) {
    $chars = str_split($string);

    for ($i = 0; $i < count($chars) - 1; $i++) {
        if ($chars[$i] === $chars[$i + 1]) {
            return true;
        }
    }

    return false;
}

function hasNoProhibitedSubstrings($string) {
    $prohibited = ['ab', 'cd', 'pq', 'xy'];

    foreach ($prohibited as $substring) {
        if (strpos($string, $substring) !== false) {
            return false;
        }
    }

    return true;
}

function isNiceString($string) {
    return hasThreeVowels($string) && hasTwiceInRow($string) && hasNoProhibitedSubstrings($string);
}

$niceCount = 0;

foreach ($lines as $line) {
    if (isNiceString($line)) {
        $niceCount++;
    }
}

echo $niceCount . PHP_EOL;