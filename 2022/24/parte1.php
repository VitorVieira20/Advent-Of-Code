<?php

$filePath = "24/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$blizzards = array_fill(0, 4, []);

for ($r = 1; $r < count($lines); $r++) {
    $line = $lines[$r];
    for ($c = 1; $c < strlen($line); $c++) {
        $item = $line[$c];
        if (strpos('<>^v', $item) !== false) {
            $direction = strpos('<>^v', $item);
            $blizzards[$direction][] = [$r - 1, $c - 1];
        }
    }
}

$queue = [ [0, -1, 0] ];  // Time, Row, Column

$seen = [];

$target = [count($lines) - 1, strlen($lines[0]) - 2];

$r = count($lines) - 1;
$c = strlen($lines[0]) - 1;
$lcm = $r * $c / gcd($r, $c);

function gcd($a, $b) {
    while ($b) {
        $a = $a % $b;
        list($a, $b) = [$b, $a];
    }
    return $a;
}

while (count($queue) > 0) {
    list($time, $cr, $cc) = array_shift($queue);

    $time++;

    $moves = [[0, 1], [0, -1], [-1, 0], [1, 0], [0, 0]];

    foreach ($moves as [$dr, $dc]) {
        $nr = $cr + $dr;
        $nc = $cc + $dc;

        if ([$nr, $nc] == $target) {
            echo $time . PHP_EOL;
            exit(0);
        }

        if (($nr < 0 || $nc < 0 || $nr >= $r || $nc >= $c) && !($nr == -1 && $nc == 0)) {
            continue;
        }

        $fail = false;

        if (!($nr == -1 && $nc == 0)) {
            foreach ([ [0, 0, -1], [1, 0, 1], [2, -1, 0], [3, 1, 0] ] as [$i, $tr, $tc]) {
                if (in_array([($nr - $tr * $time) % $r, ($nc - $tc * $time) % $c], $blizzards[$i])) {
                    $fail = true;
                    break;
                }
            }
        }

        if (!$fail) {
            $key = [$nr, $nc, $time % $lcm];
            if (in_array($key, $seen)) {
                continue;
            }

            $seen[] = $key;
            $queue[] = [$time, $nr, $nc];
        }
    }
}