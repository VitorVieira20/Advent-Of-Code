<?php

$filePath = "06/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);
array_push($lines, '');

$index = 0;
$persons = 0;
$groups = [];

foreach ($lines as $line) {
    if ($line === '') {
        $groups[$index]['persons'] = $persons;
        $index++;
        $persons = 0;
    } else {
        $answers = str_split($line);
        foreach ($answers as $answer) {
            if (isset($groups[$index]['count'][$answer])) {
                $groups[$index]['count'][$answer] += 1;
            } else {
                $groups[$index]['count'][$answer] = 1;
            }
        }
        $persons++;
    }
}

$total = 0;

foreach ($groups as $group) {
    $counts = $group['count'];
    $persons = $group['persons'];

    foreach ($counts as $answer => $count) {
        if ($count === $persons) {
            $total++;
        }
    }
}

echo $total . PHP_EOL;
