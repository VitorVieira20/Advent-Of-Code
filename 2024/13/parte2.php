<?php

$filePath = "13/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

function storeInputs($lines)
{
    $behaviors = [];

    $index = 0;
    $counter = 0;

    foreach ($lines as $line) {
        $counter++;
        $behaviors[$index][] = $line;
        if ($counter === 3) {
            $index++;
            $counter = 0;
        }
    }

    return $behaviors;
}

function getEquations($behaviors)
{
    $equations = [];

    foreach ($behaviors as $behavior) {
        $equations[] = storeSystemVariable($behavior);
    }

    return $equations;
}


function storeSystemVariable($behavior)
{
    $variables = [];

    if (preg_match('/X\+(\d+), Y\+(\d+)/', $behavior[0], $matchesA)) {
        $variables['A1'] = (int)$matchesA[1];
        $variables['A2'] = (int)$matchesA[2];
    }

    if (preg_match('/X\+(\d+), Y\+(\d+)/', $behavior[1], $matchesB)) {
        $variables['B1'] = (int)$matchesB[1];
        $variables['B2'] = (int)$matchesB[2];
    }

    if (preg_match('/X=(\d+), Y=(\d+)/', $behavior[2], $matchesPrize)) {
        $variables['C1'] = (int)$matchesPrize[1] + 10000000000000;
        $variables['C2'] = (int)$matchesPrize[2] + 10000000000000;
    }

    return $variables;
}


function solveSystem($A1, $A2, $B1, $B2, $C1, $C2)
{
    $denominator = $A2 - ($B2 * $A1 / $B1);
    if ($denominator == 0) {
        return "O sistema não tem solução única (divisão por zero).";
    }

    $x = ($C2 - ($B2 * $C1 / $B1)) / $denominator;
    $y = ($C1 - $A1 * $x) / $B1;

    return ["x" => $x, "y" => $y];
}

function calculateFewTokens($equations)
{
    $total = 0;

    foreach ($equations as $equation) {
        $A1 = $equation['A1'];
        $A2 = $equation['A2'];
        $B1 = $equation['B1'];
        $B2 = $equation['B2'];
        $C1 = $equation['C1'];
        $C2 = $equation['C2'];

        $result = solveSystem($A1, $A2, $B1, $B2, $C1, $C2);

        if (is_string($result)) {
            echo $result . PHP_EOL;
        } else {
            if (ctype_digit((string)$result['x']) && ctype_digit((string)$result['y'])) {
                $total += 3 * $result['x'];
                $total += $result['y'];
            }
        }
    }

    return $total;
}

$behaviors = storeInputs($lines);

$equations = getEquations($behaviors);

$total = calculateFewTokens($equations);

echo $total . PHP_EOL;
