<?php

$filePath = "01/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$n = count($lines);

for ($i = 0; $i < $n - 1; $i++) {
    for($j = $i + 1; $j < $n; $j++) {
        if ($lines[$i] + $lines[$j] === 2020) {
            echo $lines[$i] * $lines[$j] . PHP_EOL;
            break 2;
        }
    }
}