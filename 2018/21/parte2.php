<?php

// This code may take a while

$filePath = "21/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$ip = (int)explode(" ", array_shift($lines))[1];

$instructions = [];

foreach ($lines as $line) {
    preg_match('/(\w+) (\d+) (\d+) (\d+)/', $line, $matches);
    $instructions[] = [$matches[1], (int)$matches[2], (int)$matches[3], (int)$matches[4]];
}

function executeProgram($instructions, $ipRegister)
{
    $seen = [];
    $last = null;
    $registers = [0, 0, 0, 0, 0, 0];

    while (true) {
        $ip = $registers[$ipRegister];
        if ($ip < 0 || $ip >= count($instructions)) {
            break;
        }

        [$op, $a, $b, $c] = $instructions[$ip];
        $registers = executeInstruction($op, $a, $b, $c, $registers);

        if ($ip == 28) {
            $value = $registers[$a];

            if (isset($seen[$value])) {
                return $last;
            }

            $seen[$value] = true;
            $last = $value;
        }

        $registers[$ipRegister]++;
    }

    return null;
}

function executeInstruction($op, $a, $b, $c, $registers)
{
    switch ($op) {
        case 'addr':
            $registers[$c] = $registers[$a] + $registers[$b];
            break;
        case 'addi':
            $registers[$c] = $registers[$a] + $b;
            break;
        case 'mulr':
            $registers[$c] = $registers[$a] * $registers[$b];
            break;
        case 'muli':
            $registers[$c] = $registers[$a] * $b;
            break;
        case 'banr':
            $registers[$c] = $registers[$a] & $registers[$b];
            break;
        case 'bani':
            $registers[$c] = $registers[$a] & $b;
            break;
        case 'borr':
            $registers[$c] = $registers[$a] | $registers[$b];
            break;
        case 'bori':
            $registers[$c] = $registers[$a] | $b;
            break;
        case 'setr':
            $registers[$c] = $registers[$a];
            break;
        case 'seti':
            $registers[$c] = $a;
            break;
        case 'gtir':
            $registers[$c] = ($a > $registers[$b]) ? 1 : 0;
            break;
        case 'gtri':
            $registers[$c] = ($registers[$a] > $b) ? 1 : 0;
            break;
        case 'gtrr':
            $registers[$c] = ($registers[$a] > $registers[$b]) ? 1 : 0;
            break;
        case 'eqir':
            $registers[$c] = ($a == $registers[$b]) ? 1 : 0;
            break;
        case 'eqri':
            $registers[$c] = ($registers[$a] == $b) ? 1 : 0;
            break;
        case 'eqrr':
            $registers[$c] = ($registers[$a] == $registers[$b]) ? 1 : 0;
            break;
    }

    return $registers;
}


echo executeProgram($instructions, $ip) . PHP_EOL;
