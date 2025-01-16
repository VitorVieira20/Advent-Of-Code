<?php

$input = '974618352';

function solve($start)
{
    $n = strlen($start);

    $N = array_fill(0, $n + 1, null);
    $X = str_split($start);

    for ($i = 0; $i < count($X); $i++) {
        $N[(int)$X[$i]] = (int)$X[($i + 1) % count($X)];
    }

    $current = (int)$X[0];
    $nmoves = 100;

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

    $ans = '';
    $x = $N[1];
    while ($x != 1) {
        $ans .= $x;
        $x = $N[$x];
    }
    return $ans;
}


echo solve($input) . PHP_EOL;
