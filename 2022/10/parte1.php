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

$total = 0;
for ($i = 19; $i < count($cycles); $i+=40) {
    $total += ($i + 1) * $cycles[$i];
}

echo $total . PHP_EOL;