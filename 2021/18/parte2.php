<?php

$filePath = '18/input.txt';

function readInputFromFile($filePath) {   
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $numbers = array_map(fn($line) => json_decode($line, true), $lines);

    return $numbers;
}

function addSnailfishNumbers($a, $b) {
    $result = [$a, $b];
    reduce($result);
    return $result;
}

function reduce(&$number) {
    do {
        $exploded = explodeSnailfish($number);
        if (!$exploded) {
            $split = splitSnailfish($number);
        }
    } while ($exploded || $split);
}

function explodeSnailfish(&$number, $depth = 0, &$leftCarry = null, &$rightCarry = null) {
    if (is_array($number)) {
        if ($depth >= 4 && is_numeric($number[0]) && is_numeric($number[1])) {
            $leftCarry = $number[0];
            $rightCarry = $number[1];
            $number = 0;
            return true;
        }

        if (explodeSnailfish($number[0], $depth + 1, $leftCarry, $rightCarry)) {
            if ($rightCarry !== null) {
                propagateLeft($number[1], $rightCarry);
                $rightCarry = null;
            }
            return true;
        }

        if (explodeSnailfish($number[1], $depth + 1, $leftCarry, $rightCarry)) {
            if ($leftCarry !== null) {
                propagateRight($number[0], $leftCarry);
                $leftCarry = null;
            }
            return true;
        }
    }

    return false;
}

function propagateLeft(&$number, $value) {
    if (is_numeric($number)) {
        $number += $value;
    } elseif (is_array($number)) {
        propagateLeft($number[0], $value);
    }
}

function propagateRight(&$number, $value) {
    if (is_numeric($number)) {
        $number += $value;
    } elseif (is_array($number)) {
        propagateRight($number[1], $value);
    }
}

function splitSnailfish(&$number) {
    if (is_numeric($number) && $number >= 10) {
        $number = [floor($number / 2), ceil($number / 2)];
        return true;
    } elseif (is_array($number)) {
        if (splitSnailfish($number[0])) {
            return true;
        }
        if (splitSnailfish($number[1])) {
            return true;
        }
    }
    return false;
}

function calculateMagnitude($number) {
    if (is_numeric($number)) {
        return $number;
    }
    return 3 * calculateMagnitude($number[0]) + 2 * calculateMagnitude($number[1]);
}

function findLargestMagnitude($numbers) {
    $largestMagnitude = 0;

    for ($i = 0; $i < count($numbers); $i++) {
        for ($j = 0; $j < count($numbers); $j++) {
            if ($i === $j) {
                continue;
            }

            $sum1 = addSnailfishNumbers($numbers[$i], $numbers[$j]);
            $sum2 = addSnailfishNumbers($numbers[$j], $numbers[$i]);

            $magnitude1 = calculateMagnitude($sum1);
            $magnitude2 = calculateMagnitude($sum2);

            $largestMagnitude = max($largestMagnitude, $magnitude1, $magnitude2);
        }
    }

    return $largestMagnitude;
}

$numbers = readInputFromFile($filePath);

$largestMagnitude = findLargestMagnitude($numbers);

echo $largestMagnitude . PHP_EOL;