<?php

$input = '974618352';

function solve($start)
{
    $n = 1000000;

    $N = array_fill(0, $n + 1, null);
    $X = str_split($start);

    for ($i = 0; $i < count($X); $i++) {
        $N[(int)$X[$i]] = (int)$X[($i + 1) % count($X)];
    }

    $N[(int)$X[count($X) - 1]] = count($X) + 1;
    for ($i = count($X) + 1; $i <= $n; $i++) {
        $N[$i] = $i + 1;
    }
    $N[$n] = (int)$X[0];

    $current = (int)$X[0];
    $nmoves = 10000000;

    for ($i = 0; $i < $nmoves; $i++) {
        $pickup = $N[$current];
        $N[$current] = $N[$N[$N[$pickup]]];

        $dest = $current == 1 ? $n : $current - 1;
        while (in_array($dest, [$pickup, $N[$pickup], $N[$N[$pickup]]])) {
            $dest = $dest == 1 ? $n : $dest - 1;
        }

        $N[$N[$N[$pickup]]] = $N[$dest];
        $N[$dest] = $pickup;
        $current = $N[$current];
    }

    return $N[1] * $N[$N[1]];
}


echo solve($input) . PHP_EOL;
