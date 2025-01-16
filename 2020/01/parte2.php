<?php

$filePath = "01/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$n = count($lines);

for ($i = 0; $i < $n - 2; $i++) {
    for ($j = $i + 1; $j < $n - 1; $j++) {
        for ($k = $i + 2; $k < $n; $k++) {
            if ($lines[$i] + $lines[$j] + $lines[$k] === 2020) {
                echo $lines[$i] * $lines[$j] * $lines[$k] . PHP_EOL;
                break 2;
            }
        }
    }
}