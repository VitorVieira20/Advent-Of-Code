<?php

$filePath = "02/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$boxes = [];

for ($i = 0; $i < count($lines) - 1; $i++) {
    for ($j = $i + 1; $j < count($lines); $j++) {
        $differences = 0;
        $common = "";

        for ($k = 0; $k < strlen($lines[$i]); $k++) {
            if ($lines[$i][$k] === $lines[$j][$k]) {
                $common .= $lines[$i][$k];
            } else {
                $differences++;
            }

            if ($differences > 1) {
                break;
            }
        }

        if ($differences === 1) {
            echo $common . PHP_EOL;
            exit;
        }
    }
}