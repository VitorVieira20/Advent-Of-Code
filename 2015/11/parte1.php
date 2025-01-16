<?php

$input = 'hxbxwxba';

function nextPassword($password) {
    do {
        $password = incrementPassword($password);
    } while (!isValidPassword($password));
    
    return $password;
}

function incrementPassword($password) {
    $password = str_split($password);
    $index = count($password) - 1;

    while ($index >= 0) {
        if ($password[$index] === 'z') {
            $password[$index] = 'a';
            $index--;
        } else {
            $password[$index] = chr(ord($password[$index]) + 1);
            break;
        }
    }

    return implode('', $password);
}

function isValidPassword($password) {
    if (!hasIncreasingStraight($password)) {
        return false;
    }

    if (preg_match('/[iol]/', $password)) {
        return false;
    }

    if (!hasTwoDifferentPairs($password)) {
        return false;
    }

    return true;
}

function hasIncreasingStraight($password) {
    for ($i = 0; $i < strlen($password) - 2; $i++) {
        if (
            ord($password[$i]) + 1 === ord($password[$i + 1]) &&
            ord($password[$i]) + 2 === ord($password[$i + 2])
        ) {
            return true;
        }
    }
    return false;
}

function hasTwoDifferentPairs($password) {
    preg_match_all('/([a-z])\1/', $password, $matches);
    return count(array_unique($matches[1])) >= 2;
}

$nextPassword = nextPassword($input);
echo $nextPassword . PHP_EOL;