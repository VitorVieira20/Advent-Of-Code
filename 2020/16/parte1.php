<?php

$filePath = "16/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$ranges = [];
$nearby = [];

foreach ($lines as $index => $line) {
    if (preg_match('/(\w+): (\d+)-(\d+) or (\d+)-(\d+)/', $line, $matches)) {
        $ranges[] = [$matches[2], $matches[3]];
        $ranges[] = [$matches[4], $matches[5]];
    }

    if ($line == 'nearby tickets:') {
        for ($i = $index + 1; $i < count($lines); $i++) {
            $tickets = explode(',', $lines[$i]);
            $nearby[] = $tickets;
        }
        break;
    }
}

$total = 0;

foreach ($nearby as $tickets) {
    foreach ($tickets as $number) {
        if (invalid($number, $ranges)) {
            $total += $number;
        }
    }
}

echo $total . PHP_EOL;

function invalid($number, $ranges)
{
    foreach ($ranges as [$min, $max]) {
        if ($number >= $min && $number <= $max) {
            return false;
        }
    }
    return true;
}
