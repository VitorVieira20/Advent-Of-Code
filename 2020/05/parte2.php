<?php

$filePath = "05/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$seats = [];
$seatsId = [];

foreach ($lines as $line) {
    $row = substr($line, 0, 7);
    $col = substr($line, 7, 3);

    $seats[] = ['row' => $row, 'col' => $col];
}

foreach ($seats as $seat) {
    $id = [];
    $row = str_split($seat['row']);
    $start = 0;
    $end = 127;

    for ($i = 0; $i < count($row); $i++) {
        if ($row[$i] === 'F') {
            $end = floor(($start + $end) / 2);
        } else {
            $start = ceil(($start + $end) / 2);
        }
    }

    $row = $start;

    $start = 0;
    $end = 7;
    $col = str_split($seat['col']);
    for ($i = 0; $i < count($col); $i++) {
        if ($col[$i] === 'L') {
            $end = floor(($start + $end) / 2);
        } else {
            $start = ceil(($start + $end) / 2);
        }
    }

    $col = $start;

    $seatsId[] = $row * 8 + $col;
}

$max = max($seatsId) . PHP_EOL;
$min = min($seatsId) . PHP_EOL;

for ($i = $min; $i <= $max; $i++) {
    if (!in_array($i, $seatsId)) {
        echo $i . PHP_EOL;
    }
}