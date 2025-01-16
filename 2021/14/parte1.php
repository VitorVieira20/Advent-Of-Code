<?php

$filePath = "14/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$element = str_split(array_shift($lines));

$rules = [];

foreach ($lines as $line) {
    [$pair, $insertion] = explode(' -> ', $line);

    $rules[$pair] = $insertion;
}

$steps = 10;

for ($i = 0; $i < $steps; $i++) {
    $element = applyInsertion($element, $rules);
}

function applyInsertion($element, $rules) {
    $newElement[] = $element[0];

    for($i = 0; $i < count($element) - 1; $i++) {
        $pair = $element[$i] . $element[$i + 1];
        if (isset($rules[$pair])) {
            $newElement[] = $rules[$pair];
            $newElement[] = $element[$i + 1];
        } else {
            $newElement[] = $element[$i + 1];
        }
    }

    return $newElement;
}

$values = array_count_values($element);
arsort($values);

echo $values[array_key_first($values)] - $values[array_key_last($values)] . PHP_EOL;