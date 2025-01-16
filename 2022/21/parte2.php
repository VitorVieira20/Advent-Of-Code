<?php

// This solution works for small inputs, need to see a better way to resolve this later

$filePath = "21/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$yell = [];
$sum = [];

foreach ($lines as $index => $line) {
    [$name, $job] = explode(": ", $line);

    if (strlen($job) > 6) {
        $infos = explode(" ", $job);
        $sum[$name] = [
            [
                $infos[0],
                $infos[1],
                $infos[2]
            ]
        ];
    } else {
        $yell[$name] = $job;
    }

}

$humn = 1;

while (true) {
    $leftRoot = $sum["root"][0][0];
    $rightRoot = $sum["root"][0][2];
    $yellCopy = $yell;
    $yellCopy["humn"] = $humn;
    $sumCopy = $sum;

    echo $humn . PHP_EOL;

    if (resolve($sumCopy, $yellCopy, $leftRoot, $rightRoot)) {
        break;
    } else {
        $humn++;
    }
}

echo $humn . PHP_EOL;


function hasLeft($array) {
    foreach ($array as [[$n1, $type, $n2]]) {
        if (!is_numeric($n1) || !is_numeric($n2)) {
            return true;
        }
    }

    return false;
}

function tryToSolve($yell, $sum) {
    foreach ($yell as $name => $value) {
        foreach ($sum as $index => [[$n1, $type, $n2]]) {
    
            if ($n1 == $name) {
                $sum[$index][0][0] = $value;
            }
    
            if ($n2 == $name) {
                $sum[$index][0][2] = $value;
            }
        }
    }

    foreach ($sum as $name => [[$n1, $type, $n2]]) {
        if (is_numeric($n1) && is_numeric($n2)) {
            if ($type == '*') {
                $yell[$name] = (int)($n1 * $n2);
            } elseif ($type == '/') {
                $yell[$name] = (int)($n1 / $n2);
            } elseif ($type == '+') {
                $yell[$name] = (int)($n1 + $n2);
            } elseif ($type == '-') {
                $yell[$name] = (int)($n1 - $n2);
            }

            unset($sum[$name]);
        }
    }

    return [$yell, $sum];
}

function resolve($sum, $yell, $left, $right) {
    while (true) {
        if (!hasLeft($sum)) {
            break;
        }
    
        [$yell, $sum] = tryToSolve($yell, $sum);
    }

    return $yell[$left] == $yell[$right];
}