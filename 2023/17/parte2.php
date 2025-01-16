<?php

$filePath = "17/input.txt";
$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$grid = array_map(fn($line) => array_map('intval', str_split(trim($line))), $lines);

$rows = count($grid);
$cols = count($grid[0]);

// Priotity Queue and visited states
$pq = new SplPriorityQueue();
$pq->setExtractFlags(SplPriorityQueue::EXTR_BOTH);
$pq->insert([0, 0, 0, 0, 0, 0], 0);

$seen = [];

// Right, Down, Left or Up
$directions = [[0, 1], [1, 0], [0, -1], [-1, 0]];

while (!$pq->isEmpty()) {
    $current = $pq->extract();
    $hl = $current['data'][0];  // Acumulated Heat loss
    $r = $current['data'][1];   // Current row
    $c = $current['data'][2];   // Current col
    $dr = $current['data'][3];  // Row direction
    $dc = $current['data'][4];  // Col direction
    $n = $current['data'][5];   // Consecutive movemnets in same direction

    if ($r == $rows - 1 && $c == $cols - 1) {
        echo "$hl\n";
        break;
    }

    $stateKey = "$r,$c,$dr,$dc,$n";
    if (isset($seen[$stateKey])) {
        continue;
    }
    $seen[$stateKey] = true;

    if ($n < 10 && !($dr == 0 && $dc == 0)) {
        $nr = $r + $dr;
        $nc = $c + $dc;
        if ($nr >= 0 && $nr < $rows && $nc >= 0 && $nc < $cols) {
            $pq->insert([$hl + $grid[$nr][$nc], $nr, $nc, $dr, $dc, $n + 1], -($hl + $grid[$nr][$nc]));
        }
    }

    if ($n >= 4 || ($dr == 0 && $dc == 0)) {
        foreach ($directions as [$ndr, $ndc]) {
            // Evitar repetir a mesma direção ou voltar para trás
            if (!($ndr == $dr && $ndc == $dc) && !($ndr == -$dr && $ndc == -$dc)) {
                $nr = $r + $ndr;
                $nc = $c + $ndc;
                if ($nr >= 0 && $nr < $rows && $nc >= 0 && $nc < $cols) {
                    $pq->insert([$hl + $grid[$nr][$nc], $nr, $nc, $ndr, $ndc, 1], -($hl + $grid[$nr][$nc]));
                }
            }
        }
    }
}
