<?php

$filePath = "16/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$input = $lines[0];

$phases = 100;

for ($i = 1; $i <= $phases; $i++) {
    $input = solve($input);
}

$input = implode('', array_slice(str_split($input), 0, 8));

echo $input . PHP_EOL;

function pattern($i, $len)
{
    $array = [];
    $FFT = [0, 1, 0, -1];

    while (true) {
        for ($j = 0; $j < count($FFT); $j++) {
            for ($k = 0; $k < $i + 1; $k++) {
                $array[] = $FFT[$j];
            }
        }

        if (count($array) > $len) {
            break;
        }
    }

    array_shift($array);

    return array_slice($array, 0, $len);
}

function solve($input)
{
    $input = str_split($input);
    $len = count($input);
    $output = [];

    for ($i = 0; $i < $len; $i++) {
        $sum = 0;
        $pattern = pattern($i, $len);

        for ($j = 0; $j < $len; $j++) {
            $sum += $input[$j] * $pattern[$j];
        }

        $output[] = abs($sum) % 10;
    }

    return implode('', $output);
}
