<?php

$filePath = "08/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$instructions = [];

foreach ($lines as $line) {
    preg_match('/(\w+) ([+-]\d+)/', $line, $matches);
    $instructions[] = [$matches[1], $matches[2]];
}

$executed = [];
$pointer = 0;
$acc = 0;

while (true) {
    if (in_array($pointer, $executed)) {
        break;
    }

    [$instruction, $value] = $instructions[$pointer];

    $executed[] = $pointer;

    switch ($instruction) {
        case 'acc':
            $acc += $value;
            $pointer++;
            break;
        case 'jmp':
            $pointer += $value;
            break;
        case 'nop':
            $pointer++;
            break;
    }
}

echo $acc . PHP_EOL;