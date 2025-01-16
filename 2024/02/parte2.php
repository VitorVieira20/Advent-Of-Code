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

$file = fopen($filePath, 'r');

if (!file_exists($filePath)) {
    throw new Exception("Error: Unable to open the file.");
}

$safeCount = 0;

while (($line = fgets($file)) !== false) {
    $numbers = array_map('intval', explode(' ', trim($line)));


    if (isSafe(($numbers))) {
        $safeCount++;
    } else {

        // If the report is not safe we try to make them safe with only removing one level
        for ($i = 0; $i < count($numbers); $i++) {
            $modifiedNumbers = array_merge(array_slice($numbers, 0, $i), array_slice($numbers, $i + 1));
            if (isSafe($modifiedNumbers)) {
                $safeCount++;
                break;
            }
        }
    }

}

fclose($file);

echo $safeCount . PHP_EOL;

