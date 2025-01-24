<?php

$filePath = "23/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$instructions = [];

foreach ($lines as $line) {
    $data = explode(' ', $line);

    $instructions[] = [
        "type" => $data[0],
        "register" => $data[1],
        "value" => $data[2],
    ];
}


$pointer = 0;

$registers = [];

for ($i = ord('a'); $i <= ord('h'); $i++) {
    $registers[chr($i)] = 0;
}

$count = 0;

while ($pointer >= 0 && $pointer < count($instructions)) {
    $instruction = $instructions[$pointer];

    $type = $instruction["type"];
    $register = $instruction["register"];
    $value = $instruction["value"];

    switch ($type) {
        case 'set':
            if (is_numeric($value)) {
                $registers[$register] = $value;
            } else {
                $registers[$register] = $registers[$value];
            }
            $pointer++;
            break;
        case 'sub':
            if (is_numeric($value)) {
                $registers[$register] -= $value;
            } else {
                $registers[$register] -= $registers[$value];
            }
            $pointer++;
            break;
        case 'mul':
            if (is_numeric($value)) {
                $registers[$register] *= $value;
            } else {
                $registers[$register] *= $registers[$value];
            }
            $pointer++;
            $count++;
            break;
        case 'jnz':
            if (is_numeric($register)) {
                if ($register !== 0) {
                    $pointer += (int)$value;
                    break;
                }
                $pointer++;
                break;
            } else {
                if ($registers[$register] !== 0) {
                    $pointer += (int)$value;
                    break;
                }
                $pointer++;
                break;
            }
    }
}

echo $count . PHP_EOL;
