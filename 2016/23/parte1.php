<?php

$filePath = "23/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$instructions = [];
$registers = ['a' => 7, 'b' => 0, 'c' => 0, 'd' => 0];

foreach ($lines as $line) {
    if (preg_match('/cpy (-?\d+|\w+) (\w+)/', $line, $matches)) {
        $instructions[] = ['type' => 'cpy', 0 => $matches[1], 1 => $matches[2]];
    } elseif (preg_match('/jnz (-?\d+|\w+) (-?\d+|\w+)/', $line, $matches)) {
        $instructions[] = ['type' => 'jnz', 0 => $matches[1], 1 => $matches[2]];
    } elseif (preg_match('/tgl (\w+)/', $line, $matches)) {
        $instructions[] = ['type' => 'tgl', 0 => $matches[1]];
    } elseif (preg_match('/inc (\w+)/', $line, $matches)) {
        $instructions[] = ['type' => 'inc', 0 => $matches[1]];
    } elseif (preg_match('/dec (\w+)/', $line, $matches)) {
        $instructions[] = ['type' => 'dec', 0 => $matches[1]];
    }
}

$pointer = 0;

while ($pointer < count($instructions)) {
    $instruction = $instructions[$pointer];

    switch ($instruction['type']) {
        case 'inc':
            if (isset($registers[$instruction[0]])) {
                $registers[$instruction[0]]++;
            }
            $pointer++;
            break;

        case 'dec':
            if (isset($registers[$instruction[0]])) {
                $registers[$instruction[0]]--;
            }
            $pointer++;
            break;

        case 'cpy':
            if (isset($registers[$instruction[1]]) && !is_numeric($instruction[1])) {
                $registers[$instruction[1]] = is_numeric($instruction[0]) ? $instruction[0] : $registers[$instruction[0]];
            }
            $pointer++;
            break;

        case 'jnz':
            $value = is_numeric($instruction[0]) ? $instruction[0] : $registers[$instruction[0]];
            $jump = is_numeric($instruction[1]) ? $instruction[1] : $registers[$instruction[1]];

            if ($value !== 0) {
                $pointer += $jump;
            } else {
                $pointer++;
            }
            break;

        case 'tgl':
            $index = $pointer + (isset($registers[$instruction[0]]) ? $registers[$instruction[0]] : $instruction[0]);
            if ($index >= 0 && $index < count($instructions)) {
                $insToggle = $instructions[$index];

                switch ($insToggle['type']) {
                    case 'inc':
                        $instructions[$index]['type'] = 'dec';
                        break;
                    case 'dec':
                    case 'tgl':
                        $instructions[$index]['type'] = 'inc';
                        break;
                    case 'jnz':
                        $instructions[$index]['type'] = 'cpy';
                        break;
                    case 'cpy':
                        $instructions[$index]['type'] = 'jnz';
                        break;
                }
            }
            $pointer++;
            break;
    }
}

echo $registers['a'] . PHP_EOL;
