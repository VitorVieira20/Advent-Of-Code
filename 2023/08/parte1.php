<?php

$filePath = "08/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$sequence = $lines[0];

$nodes = [];

for ($i = 2; $i < count($lines); $i++) {
    $node = explode(" = ", $lines[$i]);
    preg_match("/\(([^)]+)\)/", $node[1], $matches);
    $values = $matches[1];
    $array = explode(", ", $values);
    $nodes[$node[0]] = $array; 
}

$sequenceArray = str_split($sequence);

$found = false;
$i = 0;
$count = 0;

$currentNode = $nodes["AAA"];

while (!$found) {
    if ($i >= count($sequenceArray)) {
        $i = 0;
    }

    if ($sequenceArray[$i] == "R") {
        if ($currentNode[1] == "ZZZ") {
            $found = true;
        } else {
            $nextNode = $currentNode[1];
            $currentNode = $nodes[$nextNode];
        }
    } else {
        if ($currentNode[0] == "ZZZ") {
            $found = true;
        } else {
            $nextNode = $currentNode[0];
            $currentNode = $nodes[$nextNode];
        }
    }
    $count++;
    $i++;
}

echo $count . PHP_EOL;