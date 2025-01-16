<?php

$filePath = "16/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$grid = [];
$rows = count($lines);
$cols = strlen($lines[0]);
$startR = $startC = -1;

for ($r = 0; $r < $rows; $r++) {
    $grid[$r] = str_split($lines[$r]);
    for ($c = 0; $c < $cols; $c++) {
        if ($grid[$r][$c] === "S") {
            $startR = $r;
            $startC = $c;
        }
    }
}

class PriorityQueue {
    private $queue = [];

    public function push($item, $priority) {
        $this->queue[] = ['item' => $item, 'priority' => $priority];
        usort($this->queue, fn($a, $b) => $a['priority'] <=> $b['priority']);
    }

    public function pop() {
        return array_shift($this->queue)['item'];
    }

    public function isEmpty() {
        return empty($this->queue);
    }
}

$directions = [
    [1, 0],
    [0, 1],
    [-1, 0],
    [0, -1]
];

$pq = new PriorityQueue();
$pq->push([$startR, $startC, 0, 1, 0], 0);
$seen = [];

while (!$pq->isEmpty()) {
    [$r, $c, $dr, $dc, $cost] = $pq->pop();

    if ($grid[$r][$c] === "E") {
        echo $cost . PHP_EOL;
        break;
    }

    $state = "$r,$c,$dr,$dc";
    if (isset($seen[$state])) {
        continue;
    }
    $seen[$state] = true;

    $nextSteps = [
        [$cost + 1, $r + $dr, $c + $dc, $dr, $dc],
        [$cost + 1000, $r, $c, $dc, -$dr],
        [$cost + 1000, $r, $c, -$dc, $dr]
    ];

    foreach ($nextSteps as [$newCost, $nr, $nc, $ndr, $ndc]) {
        if ($nr < 0 || $nr >= $rows || $nc < 0 || $nc >= $cols || $grid[$nr][$nc] === "#") {
            continue;
        }

        $newState = "$nr,$nc,$ndr,$ndc";
        if (isset($seen[$newState])) {
            continue;
        }

        $pq->push([$nr, $nc, $ndr, $ndc, $newCost], $newCost);
    }
}
