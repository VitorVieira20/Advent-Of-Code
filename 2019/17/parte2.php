<?php

$filePath = "17/input.txt";

$program = array_map('intval', explode(',', trim(file_get_contents($filePath))));

// Altere o valor na posição 0 para "2" para ativar o modo de movimento
$program[0] = 2;

// Define as rotinas de movimento
$mainRoutine = "A,B,C,B,A,C\n";
$functionA = "R,8,R,8\n";
$functionB = "R,4,R,4,R,8\n";
$functionC = "L,6,L,2\n";
$videoFeed = "n\n"; // "y\n" para ativar o feed de vídeo

// Converte as strings em códigos ASCII
$input = array_merge(
    array_map('ord', str_split($mainRoutine)),
    array_map('ord', str_split($functionA)),
    array_map('ord', str_split($functionB)),
    array_map('ord', str_split($functionC)),
    array_map('ord', str_split($videoFeed))
);

function intcode($program, $input = [])
{
    $output = [];
    $i = 0;
    $relativeBase = 0;
    while (true) {
        $opcode = $program[$i] % 100;
        $modes = [
            (int)($program[$i] / 100) % 10,
            (int)($program[$i] / 1000) % 10,
            (int)($program[$i] / 10000) % 10,
        ];

        $getParam = function ($index) use ($program, $i, $modes, $relativeBase) {
            $mode = $modes[$index - 1];
            $value = $program[$i + $index] ?? 0;
            if ($mode === 0) return $program[$value] ?? 0;
            if ($mode === 1) return $value;
            if ($mode === 2) return $program[$relativeBase + $value] ?? 0;
            return 0;
        };

        $writeParam = function ($index, $value) use (&$program, $i, $modes, $relativeBase) {
            $mode = $modes[$index - 1];
            $position = $program[$i + $index] ?? 0;
            if ($mode === 2) $position += $relativeBase;
            $program[$position] = $value;
        };

        if ($opcode === 99) break;

        if ($opcode === 1) {
            $writeParam(3, $getParam(1) + $getParam(2));
            $i += 4;
        } elseif ($opcode === 2) {
            $writeParam(3, $getParam(1) * $getParam(2));
            $i += 4;
        } elseif ($opcode === 3) {
            $writeParam(1, array_shift($input));
            $i += 2;
        } elseif ($opcode === 4) {
            $output[] = $getParam(1);
            $i += 2;
        } elseif ($opcode === 5) {
            $i = $getParam(1) !== 0 ? $getParam(2) : $i + 3;
        } elseif ($opcode === 6) {
            $i = $getParam(1) === 0 ? $getParam(2) : $i + 3;
        } elseif ($opcode === 7) {
            $writeParam(3, $getParam(1) < $getParam(2) ? 1 : 0);
            $i += 4;
        } elseif ($opcode === 8) {
            $writeParam(3, $getParam(1) === $getParam(2) ? 1 : 0);
            $i += 4;
        } elseif ($opcode === 9) {
            $relativeBase += $getParam(1);
            $i += 2;
        }
    }

    return $output;
}

// Executa o programa com o input fornecido
$output = intcode($program, $input);


// Obtém o último valor do output, que é a quantidade de "dust" recolhida
echo "Dust collected: " . end($output) . PHP_EOL;
