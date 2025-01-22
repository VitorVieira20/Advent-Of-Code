<?php

$filePath = "07/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$nodes = [];

foreach ($lines as $line) {
    if (str_contains($line, '->')) {
        preg_match('/(\w+) \(\d+\) ->/', $line, $matches);
        $childs = explode(', ', explode(' -> ', $line)[1]);

        $nodes[$matches[1]][] = $childs;
    }
}

$all = [];
$fathers = array_keys($nodes);

foreach ($nodes as $father => $childs) {
    $all[] = $father;

    foreach ($childs[0] as $index => $value) {
        if (in_array($value, $fathers)) {
            $all[] = $value;
        }
    }
}

$counts = array_count_values($all);

foreach ($counts as $value => $count) {
    if ($count === 1) {
        echo $value . PHP_EOL;
    }
}