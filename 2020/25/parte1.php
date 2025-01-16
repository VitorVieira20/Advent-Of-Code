<?php

$filePath = "25/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$cardPubKey = $lines[0];
$doorPubKey = $lines[1];

[$cardLoopSize, $doorLoopSize] = loops($cardPubKey, $doorPubKey);

function loops($cardPubKey, $doorPubKey)
{
    $pointer = 0;
    $value = 1;
    $cardLoopSize = null;
    $doorLoopSize = null;

    while (is_null($cardLoopSize) || is_null($doorLoopSize)) {
        $pointer++;
        $value = ($value * 7) % 20201227;

        if ($value == $cardPubKey) {
            $cardLoopSize = $pointer;
        }

        if ($value == $doorPubKey) {
            $doorLoopSize = $pointer;
        }
    }

    return [$cardLoopSize, $doorLoopSize];
}


function enctyptionKeys($cardLoopSize, $cardPubKey, $doorLoopSize, $doorPubKey)
{
    $cardEncryptionkey = 1;
    for ($i = 0; $i < $cardLoopSize; $i++) {
        $cardEncryptionkey = ($cardEncryptionkey * $doorPubKey) % 20201227;
    }

    $doorEncryptionkey = 1;
    for ($i = 0; $i < $doorLoopSize; $i++) {
        $doorEncryptionkey = ($doorEncryptionkey * $cardPubKey) % 20201227;
    }

    return [$cardEncryptionkey, $doorEncryptionkey];
}

[$cardEncryptionkey, $doorEncryptionkey] = enctyptionKeys($cardLoopSize, $cardPubKey, $doorLoopSize, $doorPubKey);

if ($cardEncryptionkey === $doorEncryptionkey) {
    echo $cardEncryptionkey . PHP_EOL;
} else {
    echo "Nenhuma chave encontrad" . PHP_EOL;
}