<?php

function is_prime($number) {
    if ($number < 2) {
        return false;
    }
    for ($i = 2; $i * $i <= $number; $i++) {
        if ($number % $i === 0) {
            return false;
        }
    }
    return true;
}

$b = 109900;
$c = 126900;

$step = 17;

$h = 0;

for ($n = $b; $n <= $c; $n += $step) {
    if (!is_prime($n)) {
        $h++;
    }
}

echo $h . PHP_EOL;