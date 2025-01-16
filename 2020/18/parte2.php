<?php

$filePath = "18/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$total = 0;

foreach ($lines as $line) {
    $line = str_replace(['(', ')'], ['( ', ' )'], $line);
    $words = explode(' ', $line);

    [$v, $idx] = EMul($words, 0);

    $total += $v;
}

function EMul($W, $i)
{
    [$t1, $i2] = EAdd($W, $i);
    $ans = $t1;
    while (true) {
        if ($i2 === count($W) || $W[$i2] === ')') {
            return [$ans, $i2];
        } else {
            [$t2, $i3] = EAdd($W, $i2 + 1);
            $ans = $ans * $t2;
            $i2 = $i3;
        }
    }
}

function EAdd($W, $i)
{
    [$t1, $i2] = Term($W, $i);
    $ans = $t1;

    while (true) {
        if ($i2 === count($W) || $W[$i2] === ')' || $W[$i2] === '*') {
            return [$ans, $i2];
        } else {
            [$t2, $i3] = Term($W, $i2 + 1);
            $ans += $t2;
            $i2 = $i3;
        }
    }
}

function Term($W, $i)
{
    if ($W[$i] === '(') {
        [$v, $i2] = EMul($W, $i + 1);
        return [$v, $i2 + 1];
    } else {
        return [(int)$W[$i], $i + 1];
    }
}

echo $total . PHP_EOL;