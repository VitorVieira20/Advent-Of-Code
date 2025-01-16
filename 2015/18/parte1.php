<?php

$filePath = "18/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$map = [];

for ($i = 0; $i < count($lines); $i++) {
    for ($j = 0; $j < strlen($lines[0]); $j++) {
        $map[$i][$j] = $lines[$i][$j];
    }
}

$steps = 100;

for ($step = 0; $step < $steps; $step++) {
    $next_map = $map;

    for ($j = 0; $j < count($map); $j++) {
        for ($k = 0; $k < count($map[0]); $k++) {
            $ons = 0;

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
}

$on_count = 0;
foreach ($map as $row) {
    $on_count += substr_count(implode('', $row), '#');
}


echo $on_count . PHP_EOL;