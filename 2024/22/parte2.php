<?php

$filePath = "22/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

function step($num) {
    $num = ($num ^ ($num * 64)) % 16777216;
    $num = ($num ^ intdiv($num, 32)) % 16777216;
    $num = ($num ^ ($num * 2048)) % 16777216;
    return $num;
}

$seq_to_total = [];

foreach ($lines as $line) {
    $num = intval($line);
    $buyer = [$num % 10];

    for ($i = 0; $i < 2000; $i++) {
        $num = step($num);
        $buyer[] = $num % 10;
    }

    $seen = [];

    for ($i = 0; $i < count($buyer) - 4; $i++) {
        $a = $buyer[$i];
        $b = $buyer[$i + 1];
        $c = $buyer[$i + 2];
        $d = $buyer[$i + 3];
        $e = $buyer[$i + 4];

        $seq = [$b - $a, $c - $b, $d - $c, $e - $d];

        $seqKey = implode(",", $seq);
        if (isset($seen[$seqKey])) continue;

        $seen[$seqKey] = true;

        if (!isset($seq_to_total[$seqKey])) {
            $seq_to_total[$seqKey] = 0;
        }
        $seq_to_total[$seqKey] += $e;
    }
}

$maxBananas = max($seq_to_total);

echo $maxBananas . PHP_EOL;