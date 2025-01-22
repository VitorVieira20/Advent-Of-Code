<?php

$filePath = "08/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$instructions = [];

foreach ($lines as $line) {
    preg_match('/(\w+) (inc|dec) (-?\d+) if (\w+) ([<>=!]+) (-?\d+)/', $line, $matches);

    $instructions[] = [
        'variable' => $matches[1],
        'operation' => $matches[2],
        'value' => (int)$matches[3],
        'condition' => [
            'register' => $matches[4],
            'operator' => $matches[5],
            'value' => (int)$matches[6]
        ],
    ];
}

$registers = [];

foreach ($instructions as $instruction) {
    $register = $instruction["variable"];
    if (!in_array($register, $registers)) {
        $registers[$register] = 0;
    }
}

print_r($registers);

foreach ($instructions as $instruction) {
    executeInstruction($instruction, $registers);
}

function executeInstruction($instruction, &$registers)
{
    $register = $instruction["variable"];
    $operation = $instruction["operation"];
    $value = $instruction["value"];

    $conditionRegister = $instruction["condition"]["register"];
    $conditionOperator = $instruction["condition"]["operator"];
    $conditionValue = $instruction["condition"]["value"];
}