<?php

$filePath = "13/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$firewall = [];

foreach ($lines as $line) {
    [$depth, $range] = explode(': ', $line);
    $firewall[$depth] = (int)$range;
}

function isCaught($firewall, $delay)
{
    foreach ($firewall as $depth => $range) {
        $cycle = 2 * ($range - 1);
        if (($delay + $depth) % $cycle == 0) {
            return true;
        }
    }
    return false;
}

$delay = 0;
while (isCaught($firewall, $delay)) {
    $delay++;
}

echo $delay . PHP_EOL;