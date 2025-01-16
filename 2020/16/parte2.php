<?php

$filePath = "16/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$ranges = [];
$nearby = [];
$myTicket = [];

foreach ($lines as $index => $line) {
    if (preg_match('/([\w\s]+): (\d+)-(\d+) or (\d+)-(\d+)/', $line, $matches)) {
        $field = $matches[1];
        $ranges[$field] = [
            [(int)$matches[2], (int)$matches[3]],
            [(int)$matches[4], (int)$matches[5]]
        ];
    }

    if ($line === 'your ticket:') {
        $myTicket = array_map('intval', explode(',', $lines[$index + 1]));
    }

    if ($line === 'nearby tickets:') {
        for ($i = $index + 1; $i < count($lines); $i++) {
            $nearby[] = array_map('intval', explode(',', $lines[$i]));
        }
    }
}

function isValidNumber($number, $ranges)
{
    foreach ($ranges as $field => $rangePairs) {
        foreach ($rangePairs as [$min, $max]) {
            if ($number >= $min && $number <= $max) {
                return true;
            }
        }
    }
    return false;
}

$validTickets = [];
foreach ($nearby as $ticket) {
    $isValidTicket = true;
    foreach ($ticket as $number) {
        if (!isValidNumber($number, $ranges)) {
            $isValidTicket = false;
            break;
        }
    }
    if ($isValidTicket) {
        $validTickets[] = $ticket;
    }
}

$fieldPositions = array_fill(0, count($myTicket), array_keys($ranges));

foreach ($validTickets as $ticket) {
    foreach ($ticket as $index => $value) {
        foreach ($ranges as $field => $rangePairs) {
            $isValid = false;
            foreach ($rangePairs as [$min, $max]) {
                if ($value >= $min && $value <= $max) {
                    $isValid = true;
                    break;
                }
            }
            if (!$isValid) {
                $key = array_search($field, $fieldPositions[$index]);
                if ($key !== false) {
                    unset($fieldPositions[$index][$key]);
                }
            }
        }
    }
}

$finalFieldPositions = [];
while (count($finalFieldPositions) < count($myTicket)) {
    foreach ($fieldPositions as $index => $fields) {
        if (count($fields) === 1) {
            $field = reset($fields);
            $finalFieldPositions[$field] = $index;
            foreach ($fieldPositions as $i => $f) {
                $key = array_search($field, $fieldPositions[$i]);
                if ($key !== false) {
                    unset($fieldPositions[$i][$key]);
                }
            }
        }
    }
}

$result = 1;
foreach ($finalFieldPositions as $field => $index) {
    if (strpos($field, 'departure') === 0) {
        $result *= $myTicket[$index];
    }
}

echo $result . PHP_EOL;
