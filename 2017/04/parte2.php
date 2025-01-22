<?php

$filePath = "04/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$total = 0;

foreach ($lines as $line) {
    $chars = explode(' ', $line);
    $valid = true;

    for ($i = 0; $i < count($chars); $i++) {
        for ($j = 0; $j < count($chars); $j++) {
            if ($i !== $j) {
                $array1 = str_split($chars[$i]);
                $array2 = str_split($chars[$j]);

                sort($array1);
                sort($array2);

                if ($array1 === $array2) {
                    $valid = false;
                    break 2;
                }
            }
        }
    }

    if ($valid) {
        $total++;
    }
}

echo $total . PHP_EOL;
