<?php
function findLastElf($numElves) {
    $powerOf3 = 1;

    while ($powerOf3 * 3 <= $numElves) {
        $powerOf3 *= 3;
    }

    if ($numElves == $powerOf3) {
        return $powerOf3;
    }

    return $numElves - $powerOf3 + max($numElves - 2 * $powerOf3, 0);
}

$numElves = 3012210;
echo findLastElf($numElves) . PHP_EOL;
