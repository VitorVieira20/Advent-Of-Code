<?php

$filePath = "15/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$a = (int)explode('with ', $lines[0])[1];
$b = (int)explode('with ', $lines[1])[1];

$pairs = 40000000;
$total = 0;

for ($i = 0; $i < $pairs; $i++) {
    $a = ($a * 16807) % 2147483647;
    $b = ($b * 48271) % 2147483647;

    $aBin = decbin($a);
    $bBin = decbin($b);

    if (substr($aBin, -16) == substr($bBin, -16)) {
        $total++;
    }
}

echo $total . PHP_EOL;