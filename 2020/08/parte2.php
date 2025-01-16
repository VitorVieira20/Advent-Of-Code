<?php

$filePath = "08/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$instructions = [];
$jmps = [];

foreach ($lines as $index => $line) {
    preg_match('/(\w+) ([+-]\d+)/', $line, $matches);
    $instructions[] = [$matches[1], $matches[2]];

    if ($matches[1] === 'jmp' && $matches !== '+0') {
        $jmps[$index] = $matches[2];
    }
}

foreach ($jmps as $index => $value) {
    $changedInstructions = $instructions;
    $changedInstructions[$index][0] = 'nop';

    [$loop, $acc] = loop($changedInstructions);

    if ($loop) {
        echo $acc . PHP_EOL;
    }
}

function loop($instructions)
{
    $executed = [];
    $pointer = 0;
    $acc = 0;
    
    while (true) {
        if (in_array($pointer, $executed)) {
            return [false, null];
        }

        if ($pointer == count($instructions)) {
            return [true, $acc];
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
}