<?php

function mixFile($numbers) {
    $length = count($numbers);
    $indices = range(0, $length - 1);

    foreach ($numbers as $i => $value) {
        $currentIndex = array_search($i, $indices);
        
        array_splice($indices, $currentIndex, 1);
        
        $newIndex = ($currentIndex + $value) % ($length - 1);
        if ($newIndex < 0) {
            $newIndex += ($length - 1);
        }

        array_splice($indices, $newIndex, 0, $i);
    }

    return array_map(fn($index) => $numbers[$index], $indices);
}

function findGroveCoordinates($numbers) {
    $mixedNumbers = mixFile($numbers);

    $zeroIndex = array_search(0, $mixedNumbers);

    $length = count($mixedNumbers);
    $coordinates = [
        $mixedNumbers[($zeroIndex + 1000) % $length],
        $mixedNumbers[($zeroIndex + 2000) % $length],
        $mixedNumbers[($zeroIndex + 3000) % $length],
    ];

    return array_sum($coordinates);
}

$filePath = "20/input.txt";

$input = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$numbers = array_map('intval', $input);

$result = findGroveCoordinates($numbers);
echo $result . PHP_EOL;
