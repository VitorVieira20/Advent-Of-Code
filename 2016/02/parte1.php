<?php

$filePath = "02/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$instructions = [];

foreach ($lines as $line) {
    $instructions[] = str_split($line);
}


$grid = [];
$n = 1;

for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $grid[$i][$j] = $n;
        $n++;
    }
}

$r = $c = 1;
$code = "";

foreach ($instructions as $instruction) {
    foreach ($instruction as $direction) {
        if ($direction == "U" && isset($grid[$r - 1][$c])) {
            $r--;
        } else if ($direction == "D" && isset($grid[$r + 1][$c])) {
            $r++;
        } elseif ($direction == "L" && isset($grid[$r][$c - 1])) {
            $c--;
        } elseif ($direction == "R" && isset($grid[$r][$c + 1])) {
            $c++;
        }
    }
    
    $code .= $grid[$r][$c];
}

echo $code . PHP_EOL;