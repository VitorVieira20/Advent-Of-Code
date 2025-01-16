<?php

$filePath = "18/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$map = [];

for ($i = 0; $i < count($lines); $i++) {
    for ($j = 0; $j < strlen($lines[0]); $j++) {
        $map[$i][$j] = $lines[$i][$j];
    }
}

function isCorner($r, $c)
{
    $size = 100;

    return ($r == 0 && $c == 0) || ($r == 0 && $c == $size - 1) || ($r == $size - 1 && $c == 0) || ($r == $size - 1 && $c == $size - 1);
}

function forceCornersOn(&$map)
{
    $size = count($map);
    $map[0][0] = '#';
    $map[0][$size - 1] = '#';
    $map[$size - 1][0] = '#';
    $map[$size - 1][$size - 1] = '#';
}

$steps = 100;

forceCornersOn($map);

for ($step = 0; $step < $steps; $step++) {
    $next_map = $map;

    for ($j = 0; $j < count($map); $j++) {
        for ($k = 0; $k < count($map[0]); $k++) {
            $ons = 0;

            if (isCorner($j, $k)) {
                continue;
            }
            foreach ([[0, -1], [0, 1], [-1, 1], [1, 1], [-1, 0], [1, 0], [1, -1], [-1, -1]] as [$dr, $dc]) {
                $nr = $j + $dr;
                $nc = $k + $dc;

                if (isset($map[$nr][$nc]) && $map[$nr][$nc] == '#') {
                    $ons++;
                }
            }

            if ($map[$j][$k] == '#' && ($ons < 2 || $ons > 3)) {
                $next_map[$j][$k] = '.';
            } elseif ($map[$j][$k] == '.' && $ons == 3) {
                $next_map[$j][$k] = '#';
            }
        }
    }

    $map = $next_map;
    forceCornersOn($map);
}

$on_count = 0;
foreach ($map as $row) {
    $on_count += substr_count(implode('', $row), '#');
}


echo $on_count . PHP_EOL;
