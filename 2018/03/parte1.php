<?php

$filePath = "03/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$areas = [];

foreach ($lines as $line) {
    preg_match('/#(\d+) @ (\d+),(\d+): (\d+)x(\d+)/', $line, $matches);

    $areas[] = ["id" => $matches[1], "col" => $matches[2], "row" => $matches[3], "width" => $matches[4], "height" => $matches[5]];
}

$grid = [];

foreach ($areas as $area) {
    $col = $area['col'];
    $row = $area['row'];
    $width = $area['width'];
    $height = $area['height'];

    for ($i = $row; $i < $row + $height; $i++) {
        for ($j = $col; $j < $col + $width; $j++) {
            if (isset($grid["$i,$j"])) {
                $grid["$i,$j"] += 1;
            } else {
                $grid["$i,$j"] = 1;
            }
        }
    }
}

$total = 0;

foreach ($grid as $cell) {
    if ($cell > 1) {
        $total++;
    }
}

echo $total . PHP_EOL;
