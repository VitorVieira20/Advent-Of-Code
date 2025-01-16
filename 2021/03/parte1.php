<?php

$filePath = "03/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$gama = $epsilon = '';

$data = [];

$rows = count($lines);
$cols = strlen($lines[0]);

for ($row = 0; $row < $rows; $row++) {
    for ($col = 0; $col < $cols; $col++) {
        $data[$col][] = $lines[$row][$col];
    }
}

foreach ($data as $col) {
    bit($col, $gama, $epsilon);
}

function bit($col, &$gama, &$epsilon)
{
    $values = array_count_values($col);
    arsort($values);

    $gama .= array_key_first($values);
    $epsilon .= array_key_last($values);
}

$gama = bindec((int)$gama);
$epsilon = bindec((int)$epsilon);

echo $gama * $epsilon . PHP_EOL;
