<?php

$filePath = "01/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$sum = 0;

for ($i = 0; $i < strlen($lines[0]); $i++) {
    $next = ($i + strlen($lines[0]) / 2) % strlen($lines[0]);
    if ((int)$lines[0][$i] === (int)($lines[0][$next])) {
        $sum += (int)$lines[0][$i];
    }
}

echo $sum . PHP_EOL;