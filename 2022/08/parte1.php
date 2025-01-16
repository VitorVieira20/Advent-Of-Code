<?php

$filePath = "08/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$map = [];
$visible = 0;
$rows = count($lines);
$cols = strlen($lines[0]);

for ($i = 0; $i < $rows; $i++) {
    for ($j = 0; $j < $cols; $j++) {
        $map[$i][$j] = $lines[$i][$j];
        
        if ($i == 0 || $i == $rows - 1 || $j == 0 || $j == $cols - 1) {
            $visible++;
        }
    }
}

for ($i = 1; $i < $rows - 1; $i++) {
    for ($j = 1; $j < $cols - 1; $j++) {
        $k = $map[$i][$j];
        
        if (
            (array_filter(range(0, $j - 1), fn($x) => $map[$i][$x] >= $k) === []) || 
            (array_filter(range($j + 1, $cols - 1), fn($x) => $map[$i][$x] >= $k) === []) ||
            (array_filter(range(0, $i - 1), fn($x) => $map[$x][$j] >= $k) === []) ||
            (array_filter(range($i + 1, $rows - 1), fn($x) => $map[$x][$j] >= $k) === [])
        ) {
            $visible++;
        }
    }
}

echo $visible . PHP_EOL;