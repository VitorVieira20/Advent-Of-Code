<?php

$filePath = "12/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$map = [];
$start = [];
$end = null;

for ($i = 0; $i < count($lines); $i++) {
    for ($j = 0; $j < strlen($lines[$i]); $j++) {
        $map[$i][$j] = $lines[$i][$j];
        if ($map[$i][$j] === 'S') {
            $start[] = [$i, $j];
            $map[$i][$j] = 'a';
        } elseif ($map[$i][$j] === 'E') {
            $end = [$i, $j];
            $map[$i][$j] = 'z';
        } elseif ($map[$i][$j] === 'a') {
            $start[] = [$i, $j];
        }
    }
}

if (!$start || !$end) {
    die("Erro: Posição inicial (S) ou final (E) não encontrada no mapa.\n");
}


foreach ($start as [$startX, $startY]) {
    $queue = [[$startX, $startY, 0]];
    $visited = [];

    while (!empty($queue)) {
        [$x, $y, $steps] = array_shift($queue);

        $key = "$x,$y";
        if (isset($visited[$key])) {
            continue;
        }

        $visited[$key] = true;

        if ($x === $end[0] && $y === $end[1]) {
            $paths[] = $steps;
            break;
        }

        foreach ([[-1, 0], [1, 0], [0, -1], [0, 1]] as [$dx, $dy]) {
            $nx = $x + $dx;
            $ny = $y + $dy;

            if ($nx >= 0 && $nx < count($map) && $ny >= 0 && $ny < strlen($lines[0])) {
                if (ord($map[$nx][$ny]) - ord($map[$x][$y]) <= 1) {
                    $queue[] = [$nx, $ny, $steps + 1];
                }
            }
        }
    }
}

sort($paths);

echo $paths[0]. PHP_EOL;
