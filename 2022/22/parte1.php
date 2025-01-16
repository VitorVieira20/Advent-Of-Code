<?php

$grid = [];
$done = false;

$filePath = "22/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$sequence = "";

foreach ($lines as $line) {
    if ($line === "") {
        $done = true;
        continue;
    }

    if ($done) {
        $sequence = $line;
    } else {
        $grid[] = $line;
    }
}

$width = max(array_map('strlen', $grid));

foreach ($grid as $i => $line) {
    $grid[$i] = str_pad($line, $width, " ");
}

$r = 0;
$c = 0; 
$dr = 0;
$dc = 1; 

while ($grid[$r][$c] !== ".") {
    $c++;
}

preg_match_all('/(\d+)([RL]?)/', $sequence, $matches, PREG_SET_ORDER);

foreach ($matches as $match) {
    $steps = (int)$match[1];
    $turn = $match[2] ?? "";

    for ($i = 0; $i < $steps; $i++) {
        $nr = $r;
        $nc = $c;

        while (true) {
            $nr = ($nr + $dr + count($grid)) % count($grid);
            $nc = ($nc + $dc + $width) % $width;

            if ($grid[$nr][$nc] !== " ") {
                break;
            }
        }

        if ($grid[$nr][$nc] === "#") {
            break;
        }

        $r = $nr;
        $c = $nc;
    }

    if ($turn === "R") {
        [$dr, $dc] = [$dc, -$dr];
    } elseif ($turn === "L") {
        [$dr, $dc] = [-$dc, $dr];
    }
}

if ($dr === 0) {
    $f = $dc === 1 ? 0 : 2;
} else {
    $f = $dr === 1 ? 1 : 3;
}

$result = 1000 * ($r + 1) + 4 * ($c + 1) + $f;

echo $result . PHP_EOL;
