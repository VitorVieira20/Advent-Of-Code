<?php

$input = 359;

$pointer = 0;
$valueAfterZero = 0;

for ($i = 1; $i <= 50000000; $i++) {
    $pointer = ($pointer + $input) % $i;
    if ($pointer == 0) {
        $valueAfterZero = $i;
    }
    $pointer++;
}

echo $valueAfterZero . PHP_EOL;
