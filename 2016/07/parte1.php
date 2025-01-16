<?php

$filePath = "07/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

function isABBA($sequence) {
    for ($i = 0; $i < strlen($sequence) - 3; $i++) {
        if ($sequence[$i] == $sequence[$i + 3] && $sequence[$i + 1] == $sequence[$i + 2] && $sequence[$i] != $sequence[$i + 1]) {
            return true;
        } 
    }

    return false;
}

function supportsTLS($line) {
    preg_match_all('/\[(.*?)\]/', $line, $hypernets);
    $hypernetSequences = $hypernets[1];
    $supernetSequences = preg_split('/\[.*?\]/', $line);

    foreach ($hypernetSequences as $hypernet) {
        if (isABBA($hypernet)) {
            return false;
        }
    }

    foreach ($supernetSequences as $supernet) {
        if (isABBA($supernet)) {
            return true;
        }
    }

    return false;
}

$total = 0;

foreach ($lines as $line) {
    if (supportsTLS($line)) {
        $total++;
    }
}

echo $total . PHP_EOL;