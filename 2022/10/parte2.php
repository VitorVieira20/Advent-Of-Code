<?php

$filePath = "10/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$cycles = [];

$currentX = 1;

foreach ($lines as $line) {
    if (str_starts_with($line, "n")) {
        $cycles[] = $currentX;

    } else {
        [$instruction, $value] = explode(" ", $line);
        $cycles[] = $currentX;
        $cycles[] = $currentX;
        $currentX += (int)$value;
    }
}

for ($i = 0; $i < count($cycles); $i += 40) {
    for ($j = 0; $j < 40; $j++) {
        if (abs($cycles[$i + $j] - $j) <= 1) {
            echo "#";
        } else {
            echo " ";
        }
    }
    echo PHP_EOL;
}
