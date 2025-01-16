<?php

$filePath = "24/input.txt";
$maze = file($filePath, FILE_IGNORE_NEW_LINES);

function bfs($start, $goal, $maze) {
    $deltas = [[1, 0], [-1, 0], [0, 1], [0, -1]];
    $queue = [[$start, 0]];
    $seen = [implode(',', $start) => true];

    while (!empty($queue)) {
        [$current, $steps] = array_shift($queue);
        [$x, $y] = $current;

        if ($current === $goal) {
            return $steps;
        }

        foreach ($deltas as [$dx, $dy]) {
            $nx = $x + $dx;
            $ny = $y + $dy;

            if (!isset($seen["$nx,$ny"]) && $maze[$ny][$nx] !== '#') {
                $queue[] = [[$nx, $ny], $steps + 1];
                $seen["$nx,$ny"] = true;
            }
        }
    }

    return PHP_INT_MAX;
}

function find_shortest($coordinates, $distances) {
    $minDist = PHP_INT_MAX;

    $points = range(1, count($coordinates) - 1);
    $permutations = generate_permutations($points);

    foreach ($permutations as $path) {
        $pathDist = $distances[0][$path[0]];

        for ($i = 0; $i < count($path) - 1; $i++) {
            $pathDist += $distances[$path[$i]][$path[$i + 1]];
        }

        $pathDist += $distances[$path[count($path) - 1]][0];

        $minDist = min($minDist, $pathDist);
    }

    return $minDist;
}

function generate_permutations($items) {
    if (count($items) <= 1) {
        return [$items];
    }

    $perms = [];
    foreach ($items as $key => $item) {
        $remaining = $items;
        unset($remaining[$key]);
        foreach (generate_permutations($remaining) as $perm) {
            $perms[] = array_merge([$item], $perm);
        }
    }

    return $perms;
}

$coordinates = [];
foreach ($maze as $y => $row) {
    for ($x = 0; $x < strlen($row); $x++) {
        if (ctype_digit($row[$x])) {
            $coordinates[(int)$row[$x]] = [$x, $y];
        }
    }
}

$distances = [];
foreach ($coordinates as $start => $startCoord) {
    foreach ($coordinates as $goal => $goalCoord) {
        if ($start !== $goal) {
            $distances[$start][$goal] = bfs($startCoord, $goalCoord, $maze);
        }
    }
}

$shortestPath = find_shortest($coordinates, $distances);
echo $shortestPath . PHP_EOL;

