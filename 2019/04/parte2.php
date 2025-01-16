<?php

$input = "273025-767253";

[$start, $end] = explode('-', $input);

$total = 0;

for ($i = $start; $i <= $end; $i++) {
    if (adjacent($i) && increase($i)) {
        $total++;
    }
}

echo $total . PHP_EOL;

function adjacent($number) 
{
    $digits = str_split($number);
    $counts = array_count_values($digits);

    foreach ($counts as $digit => $count) {
        if ($count === 2) {
            return true;
        }
    }

    return false;
}

function increase($number)
{
    $digits = str_split($number);

    for ($i = 0; $i < count($digits) - 1; $i++) {
        if ($digits[$i] > $digits[$i + 1]) {
            return false;
        }
    }

    return true;
}