<?php

$filePath = "01/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$total = 0;

foreach ($lines as $line) {
    $fuel = floor($line / 3) - 2;
    $total += $fuel;

    if ($fuel > 0) {
        while (true) {
            if ((floor($fuel / 3) - 2) <= 0) {
                break;
            }

            $fuel = floor($fuel / 3) - 2;
            $total += $fuel;
        }
    }
}

echo $total . PHP_EOL;
