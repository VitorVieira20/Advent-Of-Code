<?php

$filePath = "12/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$state = trim(explode(": ", $lines[0])[1]);
$start_len = strlen($state);

$rules = [];
foreach (array_slice($lines, 2) as $line) {
    if ($line) {
        [$before, $after] = explode(" => ", $line);
        $rules[trim($before)] = trim($after);
    }
}

$zero_idx = 0;

for ($t = 0; $t < 15000; $t++) {
    $state = '..' . $state . '..'; 
    $new_state = array_fill(0, strlen($state), '.');
    $read_state = '..' . $state . '..';
    $zero_idx += 2;

    for ($i = 0; $i < strlen($state); $i++) {
        $pat = substr($read_state, $i, 5);
        $new_state[$i] = isset($rules[$pat]) ? $rules[$pat] : '.';
    }

    $start = 0;
    $end = count($new_state) - 1;
    while ($new_state[$start] == '.') {
        $start++;
        $zero_idx--;
    }
    while ($new_state[$end] == '.') {
        $end--;
    }

    $state = implode('', array_slice($new_state, $start, $end - $start + 1));
    $algorithm = $t + 1 + $zero_idx;
}

$zero_idx = -50e9 + abs($algorithm);

$ans = 0;
for ($i = 0; $i < strlen($state); $i++) {
    if ($state[$i] == '#') {
        $ans += $i - $zero_idx;
    }
}

echo $ans . PHP_EOL;