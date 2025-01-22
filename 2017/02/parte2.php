<?php

$filePath = "02/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$sum = 0;

foreach ($lines as $line) {
    preg_match_all('/(\d+)/', $line, $matches);
    for ($i = 0; $i < count($matches[0]); $i++) {
        for ($j = 0; $j < count($matches[0]); $j++) {
            if ($j !== $i && $matches[0][$i] % $matches[0][$j] === 0) {
                $sum += $matches[0][$i] / $matches[0][$j];
                break 2;
            }
        }
    }
}

echo $sum . PHP_EOL;