<?php

$filePath = "05/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$action = [];
$overlapCount = 0;
$xStart = $xEnd = $yStart = $yEnd = 0;

foreach ($lines as $line) {
    $data = explode(' -> ', $line);
    [$x1, $y1] = array_map('intval', explode(',', $data[0]));
    [$x2, $y2] = array_map('intval', explode(',', $data[1]));

    $actions[] = [$x1, $y1, $x2, $y2];

    $xStart = min($xStart, $x1, $x2);
    $xEnd = max($xEnd, $x1, $x2);
    $yStart = min($yStart, $y1, $y2);
    $yEnd = max($yEnd, $y1, $y2);
}

$grid = array_fill(0, $xEnd - $xStart + 1, array_fill(0, $yEnd - $yStart + 1, 0));

foreach ($actions as [$x1, $y1, $x2, $y2]) {
    if ($x1 === $x2 || $y1 === $y2) {
        $xS = min($x1, $x2);
        $xE = max($x1, $x2);
        $yS = min($y1, $y2);
        $yE = max($y1, $y2);

        for ($x = $xS; $x <= $xE; $x++) {
            for ($y = $yS; $y <= $yE; $y++) {
                $grid[$x][$y] += 1;
            }
        }

    } else {
        $dx = $x2 > $x1 ? 1 : -1;
        $dy = $y2 > $y1 ? 1 : -1;

        $x = $x1;
        $y = $y1;

        while ($x !== $x2 + $dx && $y !== $y2 + $dy) {
            $grid[$x][$y] += 1;

            $x += $dx;
            $y += $dy;
        }
    }
}

for ($i = 0; $i < count($grid); $i++) {
    for ($j = 0; $j < count($grid[0]); $j++) {
        if ($grid[$i][$j] >= 2) {
            $overlapCount++;
        }
    }
}

echo $overlapCount . PHP_EOL;
