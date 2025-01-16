<?php

$filePath = "12/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$instructions = [];

foreach ($lines as $line) {
    if (preg_match('/cpy ((-?\d+)|(\w+)) (\w+)/', $line, $matches)) {
        $instructions[] = ['cpy', $matches[1], $matches[4]];
    } elseif (preg_match('/jnz ((-?\d+)|(\w+)) (-?\d+)/', $line, $matches)) {
        $instructions[] = ['jnz', $matches[1], $matches[4]];
    } elseif (preg_match('/inc (\w+)/', $line, $matches)) {
        $instructions[] = ['inc', $matches[1]];
    } elseif (preg_match('/dec (\w+)/', $line, $matches)) {
        $instructions[] = ['dec', $matches[1]];
    }
}

$registers = ['a' => 0, 'b' => 0, 'c' => 1, 'd' => 0];
$pointer = 0;

while ($pointer < count($instructions)) {
    $type = $instructions[$pointer][0];

    switch ($type) {
        case 'inc':
            $registers[$instructions[$pointer][1]]++;
            $pointer++;
            break;
        case 'dec':
            $registers[$instructions[$pointer][1]]--;
            $pointer++;
            break;
        case 'cpy':
            if (array_key_exists($instructions[$pointer][2], $registers)) {
                $value = is_numeric($instructions[$pointer][1]) ? (int) $instructions[$pointer][1] : $registers[$instructions[$pointer][1]];
                $registers[$instructions[$pointer][2]] = $value;
            }
            $pointer++;
            break;
        case 'jnz':
            $value = is_numeric($instructions[$pointer][1]) ? (int) $instructions[$pointer][1] : $registers[$instructions[$pointer][1]];
            if ($value !== 0) {
                $pointer += (int) $instructions[$pointer][2];
            } else {
                $pointer++;
            }
            break;
    }
}

echo $registers['a'] . PHP_EOL;