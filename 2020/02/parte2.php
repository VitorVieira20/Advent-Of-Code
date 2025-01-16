<?php

$filePath = "02/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$total = 0;

foreach ($lines as $line) {
    [$rules, $password] = explode(': ', $line);
    [$rule, $char] = explode(' ', $rules);
    [$pos1, $pos2] = explode('-', $rule);

    $pos1 = (int)$pos1 - 1;
    $pos2 = (int)$pos2 - 1;

    if (($password[$pos1] === $char) xor ($password[$pos2] === $char)) {
        $total++;
    }
}

echo $total . PHP_EOL;