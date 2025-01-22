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

$max = PHP_INT_MIN;

foreach ($instructions as $instruction) {
    executeInstruction($instruction, $registers, $max);
}

echo $max . PHP_EOL;

function executeInstruction($instruction, &$registers, &$max)
{
    $register = $instruction["variable"];
    $operation = $instruction["operation"];
    $value = $instruction["value"];

    $conditionRegister = $instruction["condition"]["register"];
    $conditionOperator = $instruction["condition"]["operator"];
    $conditionValue = $instruction["condition"]["value"];

    if (verifyCondition($conditionRegister, $conditionOperator, $conditionValue, $registers)) {
        applyOperation($register, $operation, $value, $registers);
        $max = max(max($registers), $max);
    }
}

function verifyCondition($conditionRegister, $conditionOperator, $conditionValue, $registers)
{
    switch ($conditionOperator) {
        case '==':
            if ($registers[$conditionRegister] === $conditionValue) {
                return true;
            }
            break;
        case '!=':
            if ($registers[$conditionRegister] !== $conditionValue) {
                return true;
            }
            break;
        case '>':
            if ($registers[$conditionRegister] > $conditionValue) {
                return true;
            }
            break;
        case '<':
            if ($registers[$conditionRegister] < $conditionValue) {
                return true;
            }
            break;
        case '>=':
            if ($registers[$conditionRegister] >= $conditionValue) {
                return true;
            }
            break;
        case '<=':
            if ($registers[$conditionRegister] <= $conditionValue) {
                return true;
            }
            break;
    }

    return false;
}

function applyOperation($register, $operation, $value, &$registers)
{
    switch ($operation) {
        case 'inc':
            $registers[$register] += $value;
            break;
        case 'dec':
            $registers[$register] -= $value;
    }
}