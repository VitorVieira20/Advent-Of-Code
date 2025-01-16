<?php

function getTriple($hash) {
    for ($i = 0; $i < strlen($hash) - 2; $i++) {
        if ($hash[$i] === $hash[$i+1] && $hash[$i] === $hash[$i+2]) {
            return $hash[$i]; // Retorna o caractere da tripleta
        }
    }
    return null;
}

function containsQuintuple($hash, $char) {
    return strpos($hash, str_repeat($char, 5)) !== false;
}

function findKeys($salt) {
    $keys = [];
    $index = 0;
    $hashes = [];

    while (count($keys) < 64) {
        if (!isset($hashes[$index])) {
            $hashes[$index] = md5($salt . $index);
        }
        $hash = $hashes[$index];

        $tripleChar = getTriple($hash);

        if ($tripleChar !== null) {
            for ($i = $index + 1; $i <= $index + 1000; $i++) {
                if (!isset($hashes[$i])) {
                    $hashes[$i] = md5($salt . $i);
                }
                if (containsQuintuple($hashes[$i], $tripleChar)) {
                    $keys[] = $index;
                    break;
                }
            }
        }

        $index++;
    }

    return $keys[63]; // Retorna o índice da 64ª chave
}

$salt = 'zpqevtbw';

$result = findKeys($salt);

echo $result . PHP_EOL;