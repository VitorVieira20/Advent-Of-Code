<?php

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


while (true) {
    if (!hasLeft($sum)) {
        break;
    }

    [$yell, $sum] = tryToSolve($yell, $sum);
}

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

echo $yell["root"] . PHP_EOL;