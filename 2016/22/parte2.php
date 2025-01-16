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

$emptyNode = null;
$firstWall= null;

for ($i = 0; $i < count($nodes); $i++) {
    if ($nodes[$i]['used'] == 0) {
        $emptyNode = $nodes[$i];
        break;
    }

    if (!$firstWall && $nodes[$i]['used'] > 100) {
        $firstWall = $nodes[$i];
    }
}

$steps = 0;
$steps += $emptyNode['x'] - $firstWall['x'] + 1;
$steps += $emptyNode['y'];
$steps += 29 - $firstWall['x'];
$steps += (29 - 1) * 5;
$steps++;

echo $steps . PHP_EOL;