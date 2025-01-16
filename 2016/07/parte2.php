<?php

$filePath = "07/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

function findAllABAs($sequence) {
    $abas = [];
    for ($i = 0; $i < strlen($sequence) - 2; $i++) {
        if ($sequence[$i] == $sequence[$i + 2] && $sequence[$i] != $sequence[$i + 1]) {
            $abas[] = $sequence[$i] . $sequence[$i + 1] . $sequence[$i + 2];
        }
    }
    return $abas;
}

function supportsSSL($line) {
    preg_match_all('/\[(.*?)\]/', $line, $hypernets);
    $hypernetSequences = $hypernets[1];
    $supernetSequences = preg_split('/\[.*?\]/', $line);

    $allSupernetABAs = [];
    foreach ($supernetSequences as $supernet) {
        $allSupernetABAs = array_merge($allSupernetABAs, findAllABAs($supernet));
    }

    foreach ($allSupernetABAs as $aba) {
        $bab = $aba[1] . $aba[0] . $aba[1];
        foreach ($hypernetSequences as $hypernet) {
            if (str_contains($hypernet, $bab)) {
                return true;
            }
        }
    }

    return false;
}

$total = 0;

foreach ($lines as $line) {
    if (supportsSSL($line)) {
        $total++;
    }
}

echo $total . PHP_EOL;