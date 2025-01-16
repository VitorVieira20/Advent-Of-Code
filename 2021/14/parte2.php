<?php

$filePath = "14/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$element = array_shift($lines);

$rules = [];
foreach ($lines as $line) {
    [$pair, $insertion] = explode(' -> ', $line);
    $rules[$pair] = $insertion;
}

$pairCounts = [];
for ($i = 0; $i < strlen($element) - 1; $i++) {
    $pair = $element[$i] . $element[$i + 1];
    if (!isset($pairCounts[$pair])) {
        $pairCounts[$pair] = 0;
    }
    $pairCounts[$pair]++;
}


$charCounts = array_count_values(str_split($element));

$steps = 40;

for ($i = 0; $i < $steps; $i++) {
    $newPairCounts = [];
    foreach ($pairCounts as $pair => $count) {
        if (isset($rules[$pair])) {
            $insert = $rules[$pair];

            if (!isset($charCounts[$insert])) {
                $charCounts[$insert] = 0;
            }
            $charCounts[$insert] += $count;

            $newPair1 = $pair[0] . $insert;
            $newPair2 = $insert . $pair[1];

            if (!isset($newPairCounts[$newPair1])) {
                $newPairCounts[$newPair1] = 0;
            }
            if (!isset($newPairCounts[$newPair2])) {
                $newPairCounts[$newPair2] = 0;
            }

            $newPairCounts[$newPair1] += $count;
            $newPairCounts[$newPair2] += $count;
        } else {
            if (!isset($newPairCounts[$pair])) {
                $newPairCounts[$pair] = 0;
            }
            $newPairCounts[$pair] += $count;
        }
    }
    $pairCounts = $newPairCounts;
}

arsort($charCounts);
echo reset($charCounts) - end($charCounts) . PHP_EOL;
