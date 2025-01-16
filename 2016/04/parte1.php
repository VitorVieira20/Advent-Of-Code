<?php

$filePath = "04/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$rooms = [];

foreach ($lines as $line) {
    preg_match('/([a-z-]+)-(\d+)\[([a-z]+)\]/', $line, $matches);

    $word = str_split(str_replace('-', '', $matches[1]));

    $chars = [];

    for ($i = 0; $i < count($word); $i++) {
        if (isset($chars[$word[$i]])) {
            $chars[$word[$i]]++;
        } else {
            $chars[$word[$i]] = 1;
        }
    }
    
    uksort($chars, function ($a, $b) use ($chars) {
        if ($chars[$a] === $chars[$b]) {
            return strcmp($a, $b);
        }
        return $chars[$b] - $chars[$a];
    });


    $rooms[] = [$chars, $matches[2], $matches[3]];
}

$total = 0;

foreach ($rooms as $room) {
    $checksum = $room[2];
    
    $topFive = implode('', array_keys($room[0]));

    if (substr($topFive, 0, 5) === $checksum) {
        $total += $room[1];
    }
}

echo $total . PHP_EOL;