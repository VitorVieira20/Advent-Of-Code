<?php

$filePath = "08/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$numbers = array_map('intval', explode(' ', trim($lines[0])));

function parseNode(&$numbers, &$sum)
{
    $numChildren = array_shift($numbers);
    $numMetadata = array_shift($numbers);

    for ($i = 0; $i < $numChildren; $i++) {
        parseNode($numbers, $sum);
    }

    for ($i = 0; $i < $numMetadata; $i++) {
        $metadata = array_shift($numbers);
        $sum += $metadata;
    }
}

$sum = 0;

parseNode($numbers, $sum);

echo $sum . PHP_EOL;