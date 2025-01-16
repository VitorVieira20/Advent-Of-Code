<?php

$filePath = "25/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

function run($lines, $i)
{
    $instructions = [];
    $transmitted = [];

    foreach ($lines as $line) {
        if (preg_match('/cpy ((-?\d+)|(\w+)) (\w+)/', $line, $matches)) {
            $instructions[] = ['cpy', $matches[1], $matches[4]];
        } elseif (preg_match('/jnz ((-?\d+)|(\w+)) (-?\d+)/', $line, $matches)) {
            $instructions[] = ['jnz', $matches[1], $matches[4]];
        } elseif (preg_match('/inc (\w+)/', $line, $matches)) {
            $instructions[] = ['inc', $matches[1]];
        } elseif (preg_match('/dec (\w+)/', $line, $matches)) {
            $instructions[] = ['dec', $matches[1]];
        } elseif (preg_match('/out (\w+)/', $line, $matches)) {
            $instructions[] = ['out', $matches[1]];
        }
    }

    $registers = ['a' => $i, 'b' => 0, 'c' => 0, 'd' => 0];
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
            case 'out':
                $x =  $registers[$instructions[$pointer][1]];

                if (!in_array($x, [0, 1]) || $x === end($transmitted)) {
                    return false;
                } else {
                    $transmitted[] = $x;
                }

                if (count($transmitted) > 10) {
                    return true;
                }
                $pointer++;
                break;
        }
    }
}

$i = 0;

while (true) {
    $a = run($lines, $i);
    
    if ($a) {
        break;
    }

    $i++;
}

echo $i . PHP_EOL;