<?php

function gcd($a, $b) {
    while ($b) {
        $a = $a % $b;
        list($a, $b) = [$b, $a];
    }
    return $a;
}

$filePath = "24/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$blizzards = array_fill(0, 4, []);

$r = count($lines) - 1;
$c = strlen($lines[0]) - 1;
for ($i = 1; $i <= $r; $i++) {
    $line = $lines[$i];
    for ($j = 1; $j <= $c; $j++) {
        $item = $line[$j];
        if (strpos('<>^v', $item) !== false) {
            $direction = strpos('<>^v', $item);
            $blizzards[$direction][] = [$i - 1, $j - 1];
        }
    }
}

$queue = [[0, -1, 0, 0]];

$seen = [];

$targets = [[0, $c - 1], [-1, 0]];

$lcm = $r * $c / gcd($r, $c);

while (count($queue) > 0) {
    list($time, $cr, $cc, $stage) = array_shift($queue);

    $time++;

    $moves = [[0, 1], [0, -1], [-1, 0], [1, 0], [0, 0]];

    foreach ($moves as [$dr, $dc]) {
        $nr = $cr + $dr;
        $nc = $cc + $dc;

        $nstage = $stage;

        if ([$nr, $nc] == $targets[$stage % 2]) {
            if ($stage == 2) {
                echo $time . "\n";
                exit(0);
            }
            $nstage++;
        }

        if (($nr < 0 || $nc < 0 || $nr >= $r || $nc >= $c) && !in_array([$nr, $nc], $targets)) {
            continue;
        }

        $fail = false;

        if (!in_array([$nr, $nc], $targets)) {
            foreach ([ [0, 0, -1], [1, 0, 1], [2, -1, 0], [3, 1, 0] ] as [$i, $tr, $tc]) {
                if (in_array([($nr - $tr * $time) % $r, ($nc - $tc * $time) % $c], $blizzards[$i])) {
                    $fail = true;
                    break;
                }
            }
        }

        if (!$fail) {
            $key = [$nr, $nc, $nstage, $time % $lcm];
            if (in_array($key, $seen)) {
                continue;
            }

            $seen[] = $key;
            $queue[] = [$time, $nr, $nc, $nstage];
        }
    }
}