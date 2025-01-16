<?php

$filePath = "06/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$size = 1000;
$map = array_fill(0, $size, array_fill(0, $size, '.'));

$instructions = [];

foreach ($lines as $index => $line) {
    preg_match('/(\d+),(\d+)\s+through\s+(\d+),(\d+)/', $line, $matches);
    $x1 = (int)$matches[1];
    $y1 = (int)$matches[2];
    $x2 = (int)$matches[3];
    $y2 = (int)$matches[4];

    if (str_starts_with($line, 'turn on')) {
        $instructions[$index] = ["on" => [[$x1, $y1], [$x2, $y2]]];
    } elseif (str_starts_with($line, 'turn off')) {
        $instructions[$index] = ["off" => [[$x1, $y1], [$x2, $y2]]];
    } else {
        $instructions[$index] = ["toggle" => [[$x1, $y1], [$x2, $y2]]];
    }
}

foreach ($instructions as $instruction) {
    $type = key($instruction);
    $coordinates = $instruction[$type];

    [[$x1, $y1], [$x2, $y2]] = $coordinates;

    switch ($type) {
        case 'on':
            for ($i = $x1; $i <= $x2; $i++) {
                for ($j = $y1; $j <= $y2; $j++) {
                    $map[$i][$j] = '#';
                }
            }
            break;
        case 'off':
            for ($i = $x1; $i <= $x2; $i++) {
                for ($j = $y1; $j <= $y2; $j++) {
                    $map[$i][$j] = '.';
                }
            }
            break;
        case 'toggle':
            for ($i = $x1; $i <= $x2; $i++) {
                for ($j = $y1; $j <= $y2; $j++) {
                    if ($map[$i][$j] == '#') {
                        $map[$i][$j] = '.';
                    } else {
                        $map[$i][$j] = '#';
                    }
                }
            }
            break;
    }
}

$count = 0;
for ($i = 0; $i < count($map); $i++) {
    for ($j = 0; $j < count($map[0]); $j++) {
        if ($map[$i][$j] == '#') {
            $count++;
        }
    }
}

echo $count . PHP_EOL;
