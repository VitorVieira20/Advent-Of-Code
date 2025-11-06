<?php

$filePath = "16/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$lines = explode(',', $lines[0]);

$instructions = [];

foreach ($lines as $line) {
    if (preg_match('/^s(\d+)/', $line, $matches)) {
        $instructions[] = ["type" => 's', "spin" => (int)$matches[1]];
    } elseif (preg_match('/^x(\d+)\/(\d+)/', $line, $matches)) {
        $instructions[] = ["type" => 'x', "position1" => (int)$matches[1], "position2" => (int)$matches[2]];
    } elseif (preg_match('/^p(\w)\/(\w)/', $line, $matches)) {
        $instructions[] = ["type" => 'p', "char1" => $matches[1], "char2" => $matches[2]];
    }
}

$program = "";
$programs = 16;

for ($i = ord('a'); $i < ord('a') + $programs; $i++) {
    $program .= chr($i);
}

$seen = [];

$cycleLength = 0;

for ($i = 0; $i < 1000000000; $i++) {
    if (isset($seen[$program])) {
        $cycleLength = $i - $seen[$program];
        $remaining = (1000000000 - $i) % $cycleLength;
        for ($j = 0; $j < $remaining; $j++) {
            foreach ($instructions as $instruction) {
                applyDance($instruction, $program);
            }
        }
        break;
    }

    $seen[$program] = $i;

    foreach ($instructions as $instruction) {
        applyDance($instruction, $program);
    }
}

echo $program . PHP_EOL;

function applyDance($instruction, &$program)
{
    $type = $instruction["type"];

    switch ($type) {
        case 's':
            $spin = $instruction["spin"];
            spinMove($spin, $program);
            break;
        case 'x':
            $position1 = $instruction["position1"];
            $position2 = $instruction["position2"];
            exchangeMove($position1, $position2, $program);
            break;
        case 'p':
            $char1 = $instruction["char1"];
            $char2 = $instruction["char2"];
            partnerMove($char1, $char2, $program);
            break;
    }
}

function spinMove($spin, &$program)
{
    $chars = substr($program, -$spin);
    $program = $chars . str_replace($chars, '', $program);
}

function exchangeMove($position1, $position2, &$program)
{
    $char1 = $program[$position1];
    $char2 = $program[$position2];

    $program[$position1] = $char2;
    $program[$position2] = $char1;
}

function partnerMove($char1, $char2, &$program)
{
    $position1 = strpos($program, $char1);
    $position2 = strpos($program, $char2);

    $program[$position1] = $char2;
    $program[$position2] = $char1;
}
