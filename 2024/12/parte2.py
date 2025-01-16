#<?php
#
#$filePath = "12/input.txt";
#
#$lines = file($filePath, FILE_IGNORE_NEW_LINES);
#
#$garden = [];
#$plants = [];
#
#$rows = count($lines);
#$cols = strlen($lines[0]);
#
#for ($i = 0; $i < $rows; $i++) {
#    for ($j = 0; $j < $cols; $j++) {
#        $garden[$i][$j] = $lines[$i][$j];
#        if (!in_array($garden[$i][$j], $plants)) {
#            $plants[] = $garden[$i][$j];
#        }
#    }
#}
#
#function calculateRegionStats($garden, &$visited, $plant, $row, $col)
#{
#    $stack = [[$row, $col]];
#    $area = 0;
#    $sides = 0;
#    $directions = [[-1, 0], [1, 0], [0, -1], [0, 1]];
#    $region = [];
#
#    while (!empty($stack)) {
#        list($r, $c) = array_pop($stack);
#
#        if (isset($visited["$r,$c"])) {
#            continue;
#        }
#
#        $visited["$r,$c"] = true;
#        $region["$r,$c"] = true;
#        $area++;
#
#        foreach ($directions as [$dr, $dc]) {
#            $nr = $r + $dr;
#            $nc = $c + $dc;
#
#            if ($nr < 0 || $nr >= count($garden) || $nc < 0 || $nc >= count($garden[0])) {
#                $sides++;
#            } elseif ($garden[$nr][$nc] !== $plant) {
#                $sides++;
#            } elseif (!isset($visited["$nr,$nc"])) {
#               $stack[] = [$nr, $nc];
#           }
#        }
#    }
#
#    return [$area, $region];
#}
#
#function calculateSides($region, $garden)
#{
#    $array = [];
#    $index = 0;
#    foreach ($region as $cell => $value) {
#        [$r, $c] = explode(",", $cell);
#        $array[$index][] = $r;
#        $array[$index][] = $c;
#        $index++;
#    }
#
#    $sides = 0;
#    $neighbors = [];
#
#    foreach ($array as $cell) {
#        [$r, $c] = $cell;
#
#        $currNeighbors = 0;        
#
#        $directions = [
#            [-1, 0],
#            [1, 0],
#            [0, -1],
#            [0, 1]
#        ];
#
#        foreach ($directions as $direction) {
#            $nr = $r + $direction[0];
#            $nc = $c + $direction[1];
#
#
#            if (!isset($garden[$nr][$nc]) || $garden[$nr][$nc] !== $garden[$r][$c]) {
#                $currNeighbors++;
#            }
#        }
#        $neighbors[] = $currNeighbors;
#    }
#
#   for ($i = 0; $i < count($neighbors); $i++) {
#        if ($neighbors[$i] == 3) {
#            $sides += 2;
#        }
#
#        if ($neighbors[$i] == 2) {
#            if (isset($neighbors[$i - 1]) && (($neighbors[$i - 1] == 3) || ($neighbors[$i - 1] == 1))) {
#                $sides += 2;
#            } elseif (isset($neighbors[$i + 1]) && (($neighbors[$i + 1] == 3) || ($neighbors[$i + 1] == 1))) {
#                $sides += 2;
#            } else {
#                $sides++;
#            }
#        }
#    }
#
#    echo PHP_EOL;
#    return $sides;
#}
#
#$totalPrice = 0;
#$visited = [];
#
#foreach ($plants as $plant) {
#    for ($i = 0; $i < $rows; $i++) {
#        for ($j = 0; $j < $cols; $j++) {
#            if ($garden[$i][$j] === $plant && !isset($visited["$i,$j"])) {
#                list($area, $region) = calculateRegionStats($garden, $visited, $plant, $i, $j);
#               $sides = calculateSides($region, $garden);
#                $price = $area * $sides;
#                $totalPrice += $price;
#            }
#        }
#    }
#}
#
#echo $totalPrice . PHP_EOL;


# Code get from Hyper Neutrino
# https://github.com/hyperneutrino/advent-of-code/blob/main/2024/day12p2.py

from collections import deque

grid = [list(line.strip()) for line in open("12/input.txt")]

rows = len(grid)
cols = len(grid[0])

regions = []
seen = set()

for r in range(rows):
    for c in range(cols):
        if (r, c) in seen: continue
        seen.add((r, c))
        region = {(r, c)}
        q = deque([(r, c)])
        crop = grid[r][c]
        while q:
            cr, cc = q.popleft()
            for nr, nc in [(cr - 1, cc), (cr + 1, cc), (cr, cc - 1), (cr, cc + 1)]:
                if nr < 0 or nc < 0 or nr >= rows or nc >= cols: continue
                if grid[nr][nc] != crop: continue
                if (nr, nc) in region: continue
                region.add((nr, nc))
                q.append((nr, nc))
        seen |= region
        regions.append(region)


def sides(region):
    corner_candidates = set()
    for r, c in region:
        for cr, cc in [(r - 0.5, c - 0.5), (r + 0.5, c - 0.5), (r + 0.5, c + 0.5), (r - 0.5, c + 0.5)]:
            corner_candidates.add((cr, cc))
    corners = 0
    for cr, cc in corner_candidates:
        config = [(sr, sc) in region for sr, sc in [(cr - 0.5, cc - 0.5), (cr + 0.5, cc - 0.5), (cr + 0.5, cc + 0.5), (cr - 0.5, cc + 0.5)]]
        number = sum(config)
        if number == 1:
            corners += 1
        elif number == 2:
            if config == [True, False, True, False] or config == [False, True, False, True]:
                corners += 2
        elif number == 3:
            corners += 1
    return corners

print(sum(len(region) * sides(region) for region in regions))
