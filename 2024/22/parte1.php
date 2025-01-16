<?php

$filePath = "22/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$total = 0;

foreach ($lines as $secret) {
    $total += calculateSecret($secret, 2000);
}

echo $total;

function calculateSecret($secret, $times) {
    for ($i = 0; $i < $times; $i++) {
        $secret = ($secret * 64) ^ $secret;
        $secret %= 16777216;

        $secret = floor($secret / 32) ^ $secret;
        $secret %= 16777216;

        $secret = floor($secret * 2048) ^ $secret;
        $secret %= 16777216;
    }

    return $secret;
}