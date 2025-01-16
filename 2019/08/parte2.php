<?php

$filePath = "08/input.txt";

$line = file($filePath, FILE_IGNORE_NEW_LINES)[0];

$wide = 25;
$tall = 6;

$layers = [];

for ($i = 0; $i < strlen($line); $i += $wide * $tall) {
    $layer = substr($line, $i, $wide * $tall);
    $layers[] = $layer;
}

$decoded = [];

for ($i = 0; $i < strlen($layers[0]); $i++) {
    foreach ($layers as $layer) {
        if ($layer[$i] !== '2') {
            $decoded[] = $layer[$i] === '1' ? '█' : ' ';
            break;
        }
    }
}

for ($i = 0; $i < count($decoded); $i += $wide) {
    echo implode('', array_slice($decoded, $i, $wide)) . PHP_EOL;
}