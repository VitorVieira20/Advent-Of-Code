<?php

$filePath = "12/input.txt";

function sumJsonNumbers($json) {
    $data = json_decode($json, true);
    return sumAllNumbers($data);
}

function sumAllNumbers($data) {
    $sum = 0;

    if (is_array($data)) {
        foreach ($data as $value) {
            $sum += sumAllNumbers($value);
        }
    } elseif (is_numeric($data)) {
        $sum += $data;
    }

    return $sum;
}

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

echo sumJsonNumbers($lines[0]) . PHP_EOL;