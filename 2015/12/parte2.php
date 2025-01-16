<?php

$filePath = "12/input.txt";

function sumJsonNumbersIgnoringRed($json) {
    $data = json_decode($json, true);
    return sumAllNumbersIgnoringRed($data);
}

function sumAllNumbersIgnoringRed($data) {
    $sum = 0;

    if (is_array($data)) {
        if (isAssoc($data) && in_array('red', array_values($data))) {
            return 0;
        }

        foreach ($data as $key => $value) {
            $sum += sumAllNumbersIgnoringRed($value);
        }
    } elseif (is_numeric($data)) {
        $sum += $data;
    }

    return $sum;
}

function isAssoc($array) {
    return array_keys($array) !== range(0, count($array) - 1);
}

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

echo sumJsonNumbersIgnoringRed($lines[0]) . PHP_EOL;