<?php

$filePath = "08/input.txt";

$line = file($filePath, FILE_IGNORE_NEW_LINES)[0];

$wide = 25;
$tall = 6;

$min = PHP_INT_MAX;
$result = 0;

for ($i = 0; $i < strlen($line); $i += $wide * $tall) {
    $layer = substr($line, $i, $wide * $tall);
    $zeros = substr_count($layer, '0');
    $ones = substr_count($layer, '1');
    $twos = substr_count($layer, '2');

    if ($zeros < $min) {
        $min = $zeros;
        $result = $ones * $twos;
    }

}

echo $result;