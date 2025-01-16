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

function stretch_hash($hash) {
    for ($i = 0; $i < 2016; $i++) {
        $hash = md5($hash);
    }
    return $hash;
}

function findKeys($salt) {
    $keys = [];
    $index = 0;
    $hashes = [];

    while (count($keys) < 64) {
        if (!isset($hashes[$index])) {
            $initial_hash = md5($salt . $index);
            $hashes[$index] = stretch_hash($initial_hash);
        }

        $hash = $hashes[$index];

        $tripleChar = getTriple($hash);

        if ($tripleChar !== null) {
            for ($i = $index + 1; $i <= $index + 1000; $i++) {
                if (!isset($hashes[$i])) {
                    $initial_hash = md5($salt . $i);
                    $hashes[$i] = stretch_hash($initial_hash);
                }
                if (containsQuintuple($hashes[$i], $tripleChar)) {
                    $keys[] = $index;
                    break;
                }
            }
        }

        $index++;
    }

    return $keys[63];
}

$salt = 'zpqevtbw';

$result = findKeys($salt);

echo $result . PHP_EOL;