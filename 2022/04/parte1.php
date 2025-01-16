<?php

$filePath = "04/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$pairs = [];

foreach ($lines as $line) {
    [$l1, $l2] = explode("-", explode(",", $line)[0]);
    [$r1, $r2] = explode("-", explode(",", $line)[1]);
    $pairs[] = [(int)$l1, (int)$l2, (int)$r1, (int)$r2];
}

$count = 0;

foreach ($pairs as $pair) {
    [$l1, $l2, $r1, $r2] = $pair;
    if (fullyCover($l1, $l2, $r1, $r2)) {
        $count++;
    }
}

echo $count . PHP_EOL;

function fullyCover($l1, $l2, $r1, $r2) {
    if (($l1 <= $r1 && $l2 >= $r2) || ($r1 <= $l1 && $r2 >= $l2)) {
        return true;
    }

    return false;
}
