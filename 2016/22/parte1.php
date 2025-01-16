<?php

$filePath = "22/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$nodes = [];

foreach ($lines as $line) {
    if (preg_match('/\/dev\/grid\/node-x(\d+)-y(\d+)\s+(\d+)T\s+(\d+)T\s+(\d+)T\s+(\d+)%/', $line, $matches)) {
        $x = $matches[1];
        $y = $matches[2];
        $size = $matches[3];
        $used = $matches[4];
        $avail = $matches[5];
        $per = $matches[6];

        $nodes[] = [
            'x' => $x,
            'y' => $y,
            'size' => $size,
            'used' => $used,
            'avail' => $avail,
            'per' => $per
        ];
    }
}

$pairs = 0;

for ($i = 0; $i < count($nodes); $i++) {
    for ($j = 0; $j < count($nodes); $j++) {
        if ($i != $j && $nodes[$i]['used'] > 0 && ($nodes[$i]['x'] !== $nodes[$j]['x'] || $nodes[$i]['y'] !== $nodes[$j]['y']) && $nodes[$i]['used'] <= $nodes[$j]['avail']) {
            $pairs++;
        }
    }
}

echo $pairs . PHP_EOL;