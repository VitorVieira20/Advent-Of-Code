<?php

$filePath = "07/input.txt";

function parseInputFile($filePath) {
    if (!file_exists($filePath)) {
        throw new Exception("Error: Unable to open the file.");
    }
    
    $lines = file($filePath, FILE_IGNORE_NEW_LINES);

    return $lines;
}

function countValidEquations($lines)
{
    $sum = 0;

    foreach ($lines as $equation) {
        $testValue = explode(":", $equation)[0];

        $elements = explode(" ", explode(": ", $equation)[1]);

        if (canReachTarget($elements, $testValue)) {
            $sum += $testValue;
        }
    }

    return $sum;
}

$lines = parseInputFile($filePath);

$count = countValidEquations($lines);

echo $count . PHP_EOL;

// Get all possible operator combination with recurssion
function canReachTarget(array $numbers, int $target, int $currentIndex = 0, int $currentValue = 0): bool
{
    // When all numbers have beem processed
    if ($currentIndex === count($numbers)) {
        return $currentValue === $target;
    }

    // Current number
    $currentNumber = $numbers[$currentIndex];

    // If is the first number with begin the calculation
    if ($currentIndex === 0) {
        return canReachTarget($numbers, $target, $currentIndex + 1, $currentNumber);
    }

    // Concat values
    $concatenatedValue = intval("{$currentValue}{$currentNumber}");

    // Test all possibilities: "+", "*" or "||"
    return canReachTarget($numbers, $target, $currentIndex + 1, $currentValue + $currentNumber) ||
           canReachTarget($numbers, $target, $currentIndex + 1, $currentValue * $currentNumber) ||
           canReachTarget($numbers, $target, $currentIndex + 1, $concatenatedValue);
}