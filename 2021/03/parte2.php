<?php

$filePath = "03/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$oxigenNumbers = $lines;
$co2Numbers = $lines;

$cols = strlen($lines[0]);

function filterNumbers($numbers, $priority, $index)
{
    $bitCounts = array_count_values(array_column(array_map('str_split', $numbers), $index));

    if ($bitCounts[0] === $bitCounts[1]) {
        $bit = $priority;
    } else {
        $bit = ($priority === 1) ? array_search(max($bitCounts), $bitCounts) : array_search(min($bitCounts), $bitCounts);
    }

    return array_filter($numbers, function ($num) use ($index, $bit) {
        return $num[$index] == $bit;
    });
}

for ($index = 0; $index < $cols; $index++) {
    if (count($oxigenNumbers) > 1) {
        $oxigenNumbers = filterNumbers($oxigenNumbers, 1, $index);
    }
    if (count($co2Numbers) > 1) {
        $co2Numbers = filterNumbers($co2Numbers, 0, $index);
    }
}

$oxygenRating = bindec(array_values($oxigenNumbers)[0]);
$co2Rating = bindec(array_values($co2Numbers)[0]);

$lifeSupportRating = $oxygenRating * $co2Rating;


echo $lifeSupportRating . PHP_EOL;
