<?php

$input = '1113122113';
$n = 40;

for ($i = 0; $i < $n; $i++) {
    $input = solve($input);
}

echo strlen($input) . PHP_EOL;

function solve($input) {
    $length = strlen($input);
    $result = "";

    $count = 1;

    for ($i = 1; $i < $length; $i++) {
        if ($input[$i] === $input[$i - 1]) {
            $count++;
        } else {
            $result .= $count . $input[$i - 1];
            $count = 1;
        }
    }

    $result .= $count . $input[$length - 1];

    return $result;
}
