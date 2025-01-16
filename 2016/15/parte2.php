<?php

$filePath = "15/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$discs = [];

foreach ($lines as $line) {
    if (preg_match('/Disc #(\d+) has (\d+) positions; at time=(\d+), it is at position (\d+)/', $line, $matches)) {
        $discs[] = [
            "index" => $matches[1],
            "total_positions" => $matches[2],
            "time" => $matches[3],
            "initial_position" => $matches[4]
        ];
    }
}

$discs[] = [
    "index" => count($discs) + 1,
    "total_positions" => 11,
    "time" => 0,
    "initial_position" => 0
];

$time = 0;

while (true) {
    $canPass = true;
    foreach ($discs as $disc) {
        if (($disc['initial_position'] + $time + $disc['index']) % $disc["total_positions"] !== 0) {
            $canPass = false;
        }
    }

    if ($canPass) {
        break;
    }

    $time++;
}

echo $time . PHP_EOL;