<?php

$filePath = "19/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$molecule = array_pop($lines);

$replacements = [];
foreach ($lines as $line) {
    [$from, $to] = explode(" => ", $line);
    $replacements[$to] = $from;
}

uksort($replacements, function ($a, $b) {
    return strlen($b) <=> strlen($a);
});

$steps = 0;
while ($molecule !== "e") {
    foreach ($replacements as $to => $from) {
        if (strpos($molecule, $to) !== false) {
            $pattern = '/' . preg_quote($to, '/') . '/';
            $molecule = preg_replace($pattern, $from, $molecule, 1);
            $steps++;
            break;
        }
    }
}

echo $steps . PHP_EOL;