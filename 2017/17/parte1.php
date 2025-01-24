<?php

$input = 359;

$buffer = [0];
$pointer = 0;

for ($i = 1; $i <= 2017; $i++) {
    $pointer = ($pointer + $input) % count($buffer);
    array_splice($buffer, $pointer + 1, 0, $i);
    $pointer++;
}

echo $buffer[array_search(2017, $buffer) + 1] . PHP_EOL;