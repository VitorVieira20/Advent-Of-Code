<?php

$filePath = "10/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

// Start position
$rows = count($lines);
$cols = strlen($lines[0]);
$startRow = $startCol = -1;

for ($i = 0; $i < $rows; $i++) {
    for ($j = 0; $j < $cols; $j++) {
        if ($lines[$i][$j] == "S") {
            $startRow = $i;
            $startCol = $j;
            break 2;
        }
    }
}

$loop = [[$startRow, $startCol]];
$visited = [];
$visited["$startRow,$startCol"] = true;
$q = [[$startRow, $startCol]];

$directions = [
    [-1, 0],
    [1, 0],
    [0, -1],
    [0, 1]
];

// Processar a busca em largura (BFS)
while (!empty($q)) {
    list($r, $c) = array_shift($q);
    $ch = $lines[$r][$c];

    // Verificar as 4 direções
    if ($r > 0 && in_array($ch, ["S", "|", "J", "L"]) && in_array($lines[$r - 1][$c], ["|", "7", "F"]) && !isset($visited["" . ($r - 1) . "," . $c])) {
        $loop[] = [$r - 1, $c];
        $visited["" . ($r - 1) . "," . $c] = true;
        $q[] = [$r - 1, $c];
    }
    
    if ($r < $rows - 1 && in_array($ch, ["S", "|", "7", "F"]) && in_array($lines[$r + 1][$c], ["|", "J", "L"]) && !isset($visited["" . ($r + 1) . "," . $c])) {
        $loop[] = [$r + 1, $c];
        $visited["" . ($r + 1) . "," . $c] = true;
        $q[] = [$r + 1, $c];
    }
    
    if ($c > 0 && in_array($ch, ["S", "-", "7", "J"]) && in_array($lines[$r][$c - 1], ["-", "L", "F"]) && !isset($visited["" . $r . "," . ($c - 1)])) {
        $loop[] = [$r, $c - 1];
        $visited["" . $r . "," . ($c - 1)] = true;
        $q[] = [$r, $c - 1];
    }
    
    if ($c < $cols - 1 && in_array($ch, ["S", "-", "L", "F"]) && in_array($lines[$r][$c + 1], ["-", "J", "7"]) && !isset($visited["" . $r . "," . ($c + 1)])) {
        $loop[] = [$r, $c + 1];
        $visited["" . $r . "," . ($c + 1)] = true;
        $q[] = [$r, $c + 1];
    }
}

echo count($loop) / 2 . PHP_EOL;
