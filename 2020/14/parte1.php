<?php

$filePath = "14/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$masks = [];
$instructions = [];
$index = -1;

foreach ($lines as $line) {
    if (str_starts_with($line, 'mask')) {
        $index++;
        $mask = explode(' = ', $line)[1];
        $masks[$index] = $mask;
    } else {
        preg_match('/mem\[(\d+)\] = (\d+)/', $line, $matches);
        $bin = str_pad(decbin($matches[2]), 36, '0', STR_PAD_LEFT);

        $instructions[$index][] = [$matches[1], $bin];
    }
}

$total = 0;
$mem = [];

foreach ($masks as $i => $mask) {
    $ins = $instructions[$i];

    foreach ($ins as [$index, $bin]) {
        $result = '';
        for ($j = 0; $j < 36; $j++) {
            if ($mask[$j] === 'X') {
                $result .= $bin[$j];
            } else {
                $result .= $mask[$j];
            }
        }

        $mem[$index] = bindec($result);
    }
}

$total = array_sum($mem);

echo $total . PHP_EOL;