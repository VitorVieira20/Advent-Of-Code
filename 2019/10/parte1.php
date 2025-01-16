<?php

$filePath = "10/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$grid = [];

foreach ($lines as $r => $row) {
    $grid[$r] = str_split($row);
}

$rows = count($grid);
$cols = count($grid[0]);

function gcd($a, $b) {
    while ($b != 0) {
        $temp = $b;
        $b = $a % $b;
        $a = $temp;
    }
    return abs($a);
}

function countVisibleAsteroids($grid, $r, $c, $rows, $cols) {
    $directions = [];

    foreach ($grid as $r2 => $row) {
        foreach ($row as $c2 => $cell) {
            if ($cell === '#' && !($r2 === $r && $c2 === $c)) {
                $dr = $r2 - $r;
                $dc = $c2 - $c;
                $g = gcd($dr, $dc);
                $dr /= $g;
                $dc /= $g;
                $directions["$dr,$dc"] = true;
            }
        }
    }

    return count($directions);
}

$counts = [];

for ($r = 0; $r < $rows; $r++) {
    for ($c = 0; $c < $cols; $c++) {
        if ($grid[$r][$c] === '#') {
            $counts["$r,$c"] = countVisibleAsteroids($grid, $r, $c, $rows, $cols);
        }
    }
}

echo max($counts) . PHP_EOL;
