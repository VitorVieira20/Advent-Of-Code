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

$bestStation = array_keys($counts, max($counts))[0];
[$stationRow, $stationCol] = explode(',', $bestStation);

function calculateVaporizationOrder($grid, $stationRow, $stationCol) {
    $angles = [];

    foreach ($grid as $r => $row) {
        foreach ($row as $c => $cell) {
            if ($cell === '#' && !($r == $stationRow && $c == $stationCol)) {
                $dr = $r - $stationRow;
                $dc = $c - $stationCol;
                $angle = atan2($dc, -$dr);
                if ($angle < 0) $angle += 2 * M_PI;
                $distance = sqrt($dr ** 2 + $dc ** 2);

                $angleKey = number_format($angle, 10, '.', '');
                $angles[$angleKey][] = ['r' => $r, 'c' => $c, 'distance' => $distance];
            }
        }
    }

    foreach ($angles as &$asteroids) {
        usort($asteroids, fn($a, $b) => $a['distance'] <=> $b['distance']);
    }
    unset($asteroids);

    ksort($angles);

    $vaporized = [];
    while (count($vaporized) < 200) {
        foreach ($angles as $angle => &$asteroids) {
            if (!empty($asteroids)) {
                $vaporized[] = array_shift($asteroids);
            }
        }
    }

    return $vaporized;
}

$vaporizedOrder = calculateVaporizationOrder($grid, $stationRow, $stationCol);

$asteroid200 = $vaporizedOrder[199];
$result = $asteroid200['c'] * 100 + $asteroid200['r'];

echo $result . PHP_EOL;