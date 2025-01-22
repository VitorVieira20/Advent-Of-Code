<?php

$filePath = "19/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$ip = (int)substr($lines[0], strpos($lines[0], " ") + 1);
array_shift($lines);

$instructions = array_map(function ($line) {
    [$opcode, $A, $B, $C] = explode(" ", $line);
    return ["opcode" => $opcode, "A" => (int)$A, "B" => (int)$B, "C" => (int)$C];
}, $lines);

$operations = [
    "addr" => fn(&$r, $A, $B, $C) => $r[$C] = $r[$A] + $r[$B],
    "addi" => fn(&$r, $A, $B, $C) => $r[$C] = $r[$A] + $B,
    "mulr" => fn(&$r, $A, $B, $C) => $r[$C] = $r[$A] * $r[$B],
    "muli" => fn(&$r, $A, $B, $C) => $r[$C] = $r[$A] * $B,
    "banr" => fn(&$r, $A, $B, $C) => $r[$C] = $r[$A] & $r[$B],
    "bani" => fn(&$r, $A, $B, $C) => $r[$C] = $r[$A] & $B,
    "borr" => fn(&$r, $A, $B, $C) => $r[$C] = $r[$A] | $r[$B],
    "bori" => fn(&$r, $A, $B, $C) => $r[$C] = $r[$A] | $B,
    "setr" => fn(&$r, $A, $_, $C) => $r[$C] = $r[$A],
    "seti" => fn(&$r, $A, $_, $C) => $r[$C] = $A,
    "gtir" => fn(&$r, $A, $B, $C) => $r[$C] = ($A > $r[$B]) ? 1 : 0,
    "gtri" => fn(&$r, $A, $B, $C) => $r[$C] = ($r[$A] > $B) ? 1 : 0,
    "gtrr" => fn(&$r, $A, $B, $C) => $r[$C] = ($r[$A] > $r[$B]) ? 1 : 0,
    "eqir" => fn(&$r, $A, $B, $C) => $r[$C] = ($A === $r[$B]) ? 1 : 0,
    "eqri" => fn(&$r, $A, $B, $C) => $r[$C] = ($r[$A] === $B) ? 1 : 0,
    "eqrr" => fn(&$r, $A, $B, $C) => $r[$C] = ($r[$A] === $r[$B]) ? 1 : 0,
];

$registers = [1, 0, 0, 0, 0, 0];

function solve($instructions, $ip, $operations, $registers)
{
    while ($registers[$ip] >= 0 && $registers[$ip] < count($instructions)) {
        $instruction = $instructions[$registers[$ip]];

        if ($registers[$ip] == 35) {
            [$A, $B, $C, $d, $ip, $f] = $registers;

            $f = 1;
            while ($f <= $d) {
                if ($d % $f === 0) {
                    $A += $f;
                }
                $f++;
            }

            return $A;
        }

        execute($registers, $instruction, $operations);
        $registers[$ip]++;
    }

    $registers[$ip]--;
    return $registers[0];
}

function execute(&$registers, $instruction, $operations)
{
    $operations[$instruction["opcode"]](
        $registers,
        $instruction["A"],
        $instruction["B"],
        $instruction["C"]
    );
}


echo solve($instructions, $ip, $operations, $registers) . PHP_EOL;