<?php

$filePath = "06/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$len = strlen($lines[0]);
$cols = [];

for ($i = 0; $i < count($lines); $i++) {
    $chars = str_split($lines[$i]);

    for ($j = 0; $j < $len; $j++) {
        $cols[$j][] = $chars[$j];
    }
}

$string = '';

foreach ($cols as $col) {
    $string .= getMostFrequent($col);
}

echo $string . PHP_EOL;

function getMostFrequent($col) {
    $chars = [];
    
    for ($i = 0; $i < count($col); $i++) {
        if (isset($chars[$col[$i]])) {
            $chars[$col[$i]]++;
        } else {
            $chars[$col[$i]] = 1;
        }
    }

    uksort($chars, function ($a, $b) use ($chars) {
        if ($chars[$a] === $chars[$b]) {
            return strcmp($a, $b);
        }
        return $chars[$a] - $chars[$b];
    });

    $key = key($chars);

    return $key;
}