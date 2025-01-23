<?php

$filePath = "10/input.txt";

$input = trim(file_get_contents($filePath));

function knotHash($list, $lengths)
{
    $currentPosition = 0;
    $skipSize = 0;
    $listSize = count($list);

    foreach ($lengths as $length) {
        $endPosition = $currentPosition + $length;
        $sublist = [];
        for ($i = $currentPosition; $i < $endPosition; $i++) {
            $sublist[] = $list[$i % $listSize];
        }
        $sublist = array_reverse($sublist);

        for ($i = $currentPosition; $i < $endPosition; $i++) {
            $list[$i % $listSize] = array_shift($sublist);
        }

        $currentPosition = ($currentPosition + $length + $skipSize) % $listSize;
        $skipSize++;
    }

    return $list;
}

$list = range(0, 255);

$lengths = array_map('intval', explode(',', $input));

$result = knotHash($list, $lengths);

echo ($result[0] * $result[1]) . PHP_EOL;

