<?php

$filePath = "19/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$ip = (int)explode(" ", array_shift($lines))[1];

$instructions = [];

foreach ($lines as $line) {
    preg_match('/(\w+) (\d+) (\d+) (\d+)/', $line, $matches);
    $instructions[] = ["opcode" => $matches[1], "A" => (int)$matches[2], "B" => (int)$matches[3], "C" => (int)$matches[4]];
}

$registers = array_fill(0, 6, 0);

while ($registers[$ip] >= 0 && $registers[$ip] < count($instructions)) {
    $pointer = $registers[$ip];
    $instruction = $instructions[$pointer];

    execute($registers, $instruction);

    $registers[$ip]++;
}

echo $registers[0] . PHP_EOL;

function execute(&$registers, $instruction)
{
    $opcode = $instruction["opcode"];
    $A = $instruction["A"];
    $B = $instruction["B"];
    $C = $instruction["C"];

    switch ($opcode) {
        case "addr":
            $registers[$C] = $registers[$A] + $registers[$B];
            break;

        case "addi":
            $registers[$C] = $registers[$A] + $B;
            break;

        case "mulr":
            $registers[$C] = $registers[$A] * $registers[$B];
            break;

        case "muli":
            $registers[$C] = $registers[$A] * $B;
            break;

        case "banr":
            $registers[$C] = $registers[$A] & $registers[$B];
            break;

        case "bani":
            $registers[$C] = $registers[$A] & $B;
            break;

        case "borr":
            $registers[$C] = $registers[$A] | $registers[$B];
            break;

        case "bori":
            $registers[$C] = $registers[$A] | $B;
            break;

        case "setr":
            $registers[$C] = $registers[$A];
            break;

        case "seti":
            $registers[$C] = $A;
            break;

        case "gtir":
            $registers[$C] = ($A > $registers[$B]) ? 1 : 0;
            break;

        case "gtri":
            $registers[$C] = ($registers[$A] > $B) ? 1 : 0;
            break;

        case "gtrr":
            $registers[$C] = ($registers[$A] > $registers[$B]) ? 1 : 0;
            break;

        case "eqir":
            $registers[$C] = ($A === $registers[$B]) ? 1 : 0;
            break;

        case "eqri":
            $registers[$C] = ($registers[$A] === $B) ? 1 : 0;
            break;

        case "eqrr":
            $registers[$C] = ($registers[$A] === $registers[$B]) ? 1 : 0;
            break;
    }
}