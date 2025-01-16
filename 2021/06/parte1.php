<?php

$filePath = "06/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES)[0];

$fish = explode(',', $lines);

$days = 80;

for ($i = 0; $i < $days; $i++) {
    foreach ($fish as $index => $value) {
        if ($value > 0) {
            $fish[$index] -= 1;
        } else {
            $fish[$index] = 6;
            $fish[] = 8;
        }
    }
}

echo count($fish). PHP_EOL;