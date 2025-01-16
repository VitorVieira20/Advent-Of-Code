<?php

$filePath = "12/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$garden = [];
$plants = [];

$rows = count($lines);
$cols = strlen($lines[0]);

for ($i = 0; $i < $rows; $i++) {
    for ($j = 0; $j < $cols; $j++) {
        $garden[$i][$j] = $lines[$i][$j];
        if (!in_array($garden[$i][$j], $plants)) {
            $plants[] = $garden[$i][$j];
        }
    }
}

function calculateRegionStats($garden, &$visited, $plant, $row, $col) {
    $stack = [[$row, $col]];
    $area = 0;
    $perimeter = 0;
    $directions = [[-1, 0], [1, 0], [0, -1], [0, 1]];

    while (!empty($stack)) {
        list($r, $c) = array_pop($stack);

        if (isset($visited["$r,$c"])) {
            continue;
        }

        $visited["$r,$c"] = true;
        $area++;

        foreach ($directions as [$dr, $dc]) {
            $nr = $r + $dr;
            $nc = $c + $dc;

            if ($nr < 0 || $nr >= count($garden) || $nc < 0 || $nc >= count($garden[0])) {
                $perimeter++;
            } elseif ($garden[$nr][$nc] !== $plant) {
                $perimeter++;
            } elseif (!isset($visited["$nr,$nc"])) {
                $stack[] = [$nr, $nc];
            }
        }
    }

    return [$area, $perimeter];
}

$totalPrice = 0;
$visited = [];

foreach ($plants as $plant) {
    for ($i = 0; $i < $rows; $i++) {
        for ($j = 0; $j < $cols; $j++) {
            if ($garden[$i][$j] === $plant && !isset($visited["$i,$j"])) {
                list($area, $perimeter) = calculateRegionStats($garden, $visited, $plant, $i, $j);
                $price = $area * $perimeter;
                $totalPrice += $price;
                echo "Plant: $plant, Area: $area, Perimeter: $perimeter, Price: $price\n";
            }
        }
    }
}

echo $totalPrice . PHP_EOL;
