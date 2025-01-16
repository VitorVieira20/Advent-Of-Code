<?php

$filePath = '02/input.txt';

// See if the report is safe or not
function isSafe(array $numbers) {
    $isIncreasing = null;

    for ($i = 0; $i < count($numbers) - 1; $i++) {

        // Iterate trought the numbers and check if the difference is beetween 3 and 1 inclusive
        $diff = abs($numbers[$i] - $numbers[$i + 1]);

        // If is lower or greater is not safe, so return false
        if ($diff < 1 || $diff > 3) {
            return false;
        }

        // Check if the sequence is consistently increasing or decreasing
        if ($numbers[$i] < $numbers[$i + 1]) {
            if ($isIncreasing === null) {
                $isIncreasing = true;
            } elseif ($isIncreasing === false) {

                // If is already increasing and decrease is unsafe, so returns false
                return false;
            }
        } elseif ($numbers[$i] > $numbers[$i + 1]) {
            if ($isIncreasing === null) {
                $isIncreasing = false;
            } elseif ($isIncreasing === true) {

                // If is already decreasing and increase is unsafe, so returns false
                return false;
            }
        }
    }

    return true;
}

$safeCount = 0;

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

foreach ($lines as $line) {
    $numbers = array_map('intval', explode(' ', trim($line)));
    if (isSafe($numbers)) {
        $safeCount++;
    }
}

echo $safeCount . PHP_EOL;
