<?php

$filePath = "18/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$map = [];
$rows = count($lines);
$cols = strlen($lines[0]);

for ($r = 0; $r < $rows; $r++) {
    for ($c = 0; $c < $cols; $c++) {
        $map[$r][$c] = $lines[$r][$c];
    }
}

$time = 1000000000;

echo countResourcesAfter($map, $rows, $cols, $time) . PHP_EOL;

function countResourcesAfter($map, $rows, $cols, $time)
{
    $seen = [];
    $states = [];
    $cycleStart = null;
    $cycleLength = null;

    for ($i = 0; $i < $time; $i++) {
        $stateKey = mapToString($map);

        if (isset($seen[$stateKey])) {
            $cycleStart = $seen[$stateKey];
            $cycleLength = $i - $cycleStart;
            break;
        }

        $seen[$stateKey] = $i;
        $states[] = $map;

        updateMap($map, $rows, $cols);
    }

    if ($cycleStart !== null) {
        $remaining = ($time - $cycleStart) % $cycleLength;
        return countResources($states[$cycleStart + $remaining], $rows, $cols);
    }

    return countResources($map, $rows, $cols);
}

function mapToString($map)
{
    $string = "";
    foreach ($map as $row) {
        $string .= implode('', $row) . "\n";
    }
    return $string;
}

function updateMap(&$map, $rows, $cols)
{
    $newMap = [];

    for ($r = 0; $r < $rows; $r++) {
        for ($c = 0; $c < $cols; $c++) {
            $trees = 0;
            $lumber = 0;

            foreach ([[0, 1], [0, -1], [1, 0], [-1, 0], [1, 1], [1, -1], [-1, 1], [-1, -1]] as [$dr, $dc]) {
                $nr = $r + $dr;
                $nc = $c + $dc;

                if (isset($map[$nr][$nc])) {
                    if ($map[$nr][$nc] === '|') {
                        $trees++;
                    } elseif ($map[$nr][$nc] === '#') {
                        $lumber++;
                    }
                }
            }

            if ($map[$r][$c] === '.' && $trees >= 3) {
                $newMap[$r][$c] = '|';
            } elseif ($map[$r][$c] === '|' && $lumber >= 3) {
                $newMap[$r][$c] = '#';
            } elseif ($map[$r][$c] === '#' && ($trees === 0 || $lumber === 0)) {
                $newMap[$r][$c] = '.';
            } else {
                $newMap[$r][$c] = $map[$r][$c];
            }
        }
    }

    $map = $newMap;
}

function countResources($map, $rows, $cols)
{
    $trees = 0;
    $lumber = 0;

    for ($r = 0; $r < $rows; $r++) {
        for ($c = 0; $c < $cols; $c++) {
            if ($map[$r][$c] === '|') {
                $trees++;
            } elseif ($map[$r][$c] === '#') {
                $lumber++;
            }
        }
    }

    return $trees * $lumber;
}
