<?php

$input = file('21/input.txt', FILE_IGNORE_NEW_LINES);

$rows = count($input);
$cols = strlen($input[0]);

$startR = $startC = null;
foreach ($input as $r => $row) {
    if (($c = strpos($row, 'S')) !== false) {
        $startR = $r;
        $startC = $c;
        break;
    }
}

$ans = [];
$seen = ["$startR,$startC" => true];
$queue = [[$startR, $startC, 64]];

while (!empty($queue)) {
    [$r, $c, $steps] = array_shift($queue);

    if ($steps % 2 === 0) {
        $ans["$r,$c"] = true;
    }

    if ($steps === 0) {
        continue;
    }

    foreach ([[$r + 1, $c], [$r - 1, $c], [$r, $c + 1], [$r, $c - 1]] as [$nr, $nc]) {
        if ($nr < 0 || $nr >= $rows || $nc < 0 || $nc >= $cols || $input[$nr][$nc] === '#' || isset($seen["$nr,$nc"])) {
            continue;
        }

        $seen["$nr,$nc"] = true;
        $queue[] = [$nr, $nc, $steps - 1];
    }
}

echo count($ans) . PHP_EOL;
