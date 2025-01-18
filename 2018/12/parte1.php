<?php

$filePath = "12/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$initialState = null;
$rules = [];

foreach ($lines as $line) {
    if (str_starts_with($line, 'initial')) {
        $initialState = explode(': ', $line)[1];
    } else {
        [$rule, $out] = explode(' => ', $line);
        $rules[$rule] = $out;
    }
}

$generations = 20;
$offset = 0;

function applyRules($state, $rules, &$offset) {
    $paddedState = "...." . $state . "....";
    $newState = "";

    for ($i = 2; $i < strlen($paddedState) - 2; $i++) {
        $segment = substr($paddedState, $i - 2, 5);
        $newState .= $rules[$segment] ?? ".";
    }

    $offset -= 2;

    $newState = rtrim($newState, ".");
    $leadingDots = strlen($newState) - strlen(ltrim($newState, "."));
    $newState = ltrim($newState, ".");
    $offset += $leadingDots;

    return $newState;
}

function calculateSum($state, $offset) {
    $sum = 0;
    for ($i = 0; $i < strlen($state); $i++) {
        if ($state[$i] === "#") {
            $sum += $i + $offset;
        }
    }
    return $sum;
}

$currentState = $initialState;
for ($i = 0; $i < $generations; $i++) {
    $currentState = applyRules($currentState, $rules, $offset);
}

$result = calculateSum($currentState, $offset);

echo $result . PHP_EOL;
