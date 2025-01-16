<?php

$filePath = "08/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$outputs = [];

foreach ($lines as $index => $line) {
    [$in, $out] = explode(' | ', $line);

    $outputs[$index] = explode(' ', $out); 
}

$total = 0;

foreach ($outputs as $output) {
    for ($i = 0; $i < count($output); $i++) {
        if (in_array(strlen($output[$i]), [2, 3, 4, 7])) {
            $total++;
        }
    }
}

echo $total . PHP_EOL;