<?php

// Lê o arquivo e cria a grade
$filePath = "23/input.txt";
$grid = array_map('str_split', file($filePath, FILE_IGNORE_NEW_LINES));

// Encontra o ponto de partida e o ponto final
$start = [0, array_search('.', $grid[0])];
$end = [count($grid) - 1, array_search('.', $grid[count($grid) - 1])];
$points = [$start, $end];

// Percorre a grade e identifica os pontos válidos
for ($r = 0; $r < count($grid); $r++) {
    for ($c = 0; $c < strlen($grid[$r]); $c++) {
        if ($grid[$r][$c] === '#') {
            continue;
        }

        $neighbors = 0;
        foreach ([[-1, 0], [1, 0], [0, -1], [0, 1]] as $move) {
            $nr = $r + $move[0];
            $nc = $c + $move[1];

            if ($nr >= 0 && $nr < count($grid) && $nc >= 0 && $nc < strlen($grid[0]) && $grid[$nr][$nc] !== '#') {
                $neighbors++;
            }
        }

        if ($neighbors >= 3) {
            $points[] = [$r, $c];
        }
    }
}

// Cria o grafo para armazenar as conexões entre os pontos válidos
$graph = [];
foreach ($points as $pt) {
    $graph[implode(",", $pt)] = [];
}

// Função para explorar os vizinhos com DFS
function dfs($r, $c, $grid, &$graph, &$seen) {
    if (isset($graph[implode(",", [$r, $c])])) {
        return 0;
    }

    $max = -INF;
    $seen[] = [$r, $c];

    foreach ([[-1, 0], [1, 0], [0, -1], [0, 1]] as $move) {
        $nr = $r + $move[0];
        $nc = $c + $move[1];

        if ($nr >= 0 && $nr < count($grid) && $nc >= 0 && $nc < strlen($grid[0]) && $grid[$nr][$nc] !== '#' && !in_array([$nr, $nc], $seen)) {
            $graph[implode(",", [$r, $c])][implode(",", [$nr, $nc])] = 1;
            $max = max($max, dfs($nr, $nc, $grid, $graph, $seen) + 1);
        }
    }

    return $max;
}

$seen = [];
$longestHike = dfs($start[0], $start[1], $grid, $graph, $seen);

echo "O maior caminho tem $longestHike passos.\n";

?>
