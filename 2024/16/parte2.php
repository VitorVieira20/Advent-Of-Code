<?php

$filePath = "16/input.txt";

$grid = array_map('str_split', file($filePath, FILE_IGNORE_NEW_LINES));

$rows = count($grid);
$cols = count($grid[0]);

for ($r = 0; $r < $rows; $r++) {
    for ($c = 0; $c < $cols; $c++) {
        if ($grid[$r][$c] === "S") {
            $sr = $r;
            $sc = $c;
            break 2;
        }
    }
}

$pq = new SplPriorityQueue();
$pq->setExtractFlags(SplPriorityQueue::EXTR_DATA);
$pq->insert([$sr, $sc, 0, 1, 0], 0);

$lowest_cost = [];
$backtrack = [];
$best_cost = INF;
$end_states = [];

$lowest_cost["$sr,$sc,0,1"] = 0;

while (!$pq->isEmpty()) {
    list($r, $c, $dr, $dc, $cost) = $pq->extract();

    $key = "$r,$c,$dr,$dc";
    if ($cost > ($lowest_cost[$key] ?? INF)) {
        continue;
    }

    if ($grid[$r][$c] === "E") {
        if ($cost > $best_cost) break;
        $best_cost = $cost;
        $end_states[] = [$r, $c, $dr, $dc];
    }

    $moves = [
        [$cost + 1, $r + $dr, $c + $dc, $dr, $dc],
        [$cost + 1000, $r, $c, $dc, -$dr],
        [$cost + 1000, $r, $c, -$dc, $dr]
    ];

    foreach ($moves as $move) {
        list($new_cost, $nr, $nc, $ndr, $ndc) = $move;

        if ($nr < 0 || $nr >= $rows || $nc < 0 || $nc >= $cols || $grid[$nr][$nc] === "#") {
            continue;
        }

        $next_key = "$nr,$nc,$ndr,$ndc";
        $lowest = $lowest_cost[$next_key] ?? INF;

        if ($new_cost > $lowest) {
            continue;
        }

        if ($new_cost < $lowest) {
            $backtrack[$next_key] = [];
            $lowest_cost[$next_key] = $new_cost;
        }

        $backtrack[$next_key][] = [$r, $c, $dr, $dc];
        $pq->insert([$nr, $nc, $ndr, $ndc, $new_cost], -$new_cost);
    }
}

$states = $end_states;
$seen = [];

foreach ($end_states as $state) {
    $seen[implode(",", $state)] = true;
}

while (!empty($states)) {
    $key = array_shift($states);
    $state_key = implode(",", $key);

    if (!isset($backtrack[$state_key])) continue;

    foreach ($backtrack[$state_key] as $last) {
        $last_key = implode(",", $last);
        if (isset($seen[$last_key])) continue;

        $seen[$last_key] = true;
        $states[] = $last;
    }
}

$unique_tiles = [];
foreach (array_keys($seen) as $key) {
    list($r, $c, , ) = explode(",", $key);
    $unique_tiles["$r,$c"] = true;
}

echo count($unique_tiles) . PHP_EOL;