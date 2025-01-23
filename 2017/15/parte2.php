<?php

$filePath = "15/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$a = (int)explode('with ', $lines[0])[1];
$b = (int)explode('with ', $lines[1])[1];

$pairsA = [];
$pairsB = [];
$pairs = 5000000;

while (count($pairsA) < $pairs || count($pairsB) < $pairs) {
    for ($i = 0; $i < $pairs; $i++) {
        $a = ($a * 16807) % 2147483647;
        $b = ($b * 48271) % 2147483647;

        if ($a % 4 == 0) {
            $pairsA[] = decbin($a);
        }

        if ($b % 8 == 0) {
            $pairsB[] = decbin($b);
        }
    }
}

$total = 0;

for ($i = 0; $i < $pairs; $i++) {
    $aBin = $pairsA[$i];
    $bBin = $pairsB[$i];

    if (substr($aBin, -16) == substr($bBin, -16)) {
        $total++;
    }
}


echo $total . PHP_EOL;