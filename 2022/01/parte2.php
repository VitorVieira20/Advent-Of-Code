<?php

$filePath = "01/input.txt";

$lines = file($filePath);

$calories = [];

$index = 0;
foreach ($lines as $line) {
    $line = trim($line);
    if ($line === "") {
        $index++;
    } else {
        $calories[$index][] = $line;
    }
}


foreach ($calories as $elf => $cals) {
    $sum = 0;
    for ($i = 0; $i < count($cals); $i++) {
        $sum += $cals[$i];
    }

    $calories[$elf] = $sum;
}

rsort($calories);

echo ($calories[0] + $calories[1] + $calories[2]) . PHP_EOL;