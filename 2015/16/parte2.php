<?php

$filePath = "16/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$aunts = [];

$counts = [];

foreach ($lines as $index => $line) {
    preg_match('/Sue (\d+): (.+)/', $line, $matches);

    $sueNumber = (int)$matches[1];
    $things = explode(", ", $matches[2]);
    $attributes = [];

    foreach ($things as $thing) {
        [$key, $value] = explode(": ", $thing);
        $attributes[$key] = (int)$value;
    }

    $aunts[$sueNumber] = $attributes;
}

$list = [
    "children" => 3,
    "cats" => 7,
    "samoyeds" => 2,
    "pomeranians" => 3,
    "akitas" => 0,
    "vizslas" => 0,
    "goldfish" => 5,
    "trees" => 3,
    "cars" => 2,
    "perfumes" => 1,
];

function matchesRules($aunt, $list) {
    foreach ($aunt as $key => $value) {
        if (!isset($list[$key])) {
            continue;
        }

        if ($key === "cats" || $key === "trees") {
            if ($value <= $list[$key]) {
                return false;
            }
        } elseif ($key === "pomeranians" || $key === "goldfish") {
            if ($value >= $list[$key]) {
                return false;
            }
        } else {
            if ($value !== $list[$key]) {
                return false;
            }
        }
        
    }

    return true;
}

foreach ($aunts as $sueNumber => $attributes) {
    if (matchesRules($attributes, $list)) {
        echo $sueNumber . PHP_EOL;
        break;
    }
}