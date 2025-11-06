<?php

$filePath = "18/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$instructions = [];
$registers = [];

foreach ($lines as $line) {
    $data = explode(' ', $line);

    if (!isset($registers[$data[1]])) {
        $registers[$data[1]] = 0;
    }

    $instructions[] = [
        "type" => $data[0],
        "register" => $data[1],
        "value" => $data[2] ?? null,
    ];
}

print_r($instructions);
print_r($registers);

$pointer = 0;
$sound = 0;

while ($pointer >= 0 && $pointer < count($instructions)) {
    $instruction = $instructions[$pointer];

    $type = $instruction["type"];
    $register = $instruction["register"];
    $value = $instruction["value"];

    $val = is_numeric($value) ? (int)$value : ($registers[$value] ?? 0);

    if (!isset($registers[$register])) {
        $registers[$register] = 0;
    }

    switch ($type) {
        case 'snd':
            $sound = $registers[$register];
            $pointer++;
            break;

        case 'set':
            $registers[$register] = $val;
            $pointer++;
            break;

        case 'add':
            $registers[$register] += $val;
            $pointer++;
            break;

        case 'mul':
            $registers[$register] *= $val;
            $pointer++;
            break;

        case 'mod':
            $registers[$register] %= $val;
            $pointer++;
            break;

        case 'rcv':
            if ($registers[$register] !== 0) {
                echo  $sound . PHP_EOL;
                exit;
            }
            $pointer++;
            break;

        case 'jgz':
            $check = is_numeric($register) ? (int)$register : $registers[$register];
            if ($check > 0) {
                $pointer += $val;
            } else {
                $pointer++;
            }
            break;
    }
}
