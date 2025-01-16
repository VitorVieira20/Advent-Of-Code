<?php

function parseInput($filePath)
{
    return array_map('str_split', file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
}

function findPortals($grid)
{
    $portals = [];
    $portalPositions = [];

    for ($y = 0; $y < count($grid); $y++) {
        for ($x = 0; $x < count($grid[$y]); $x++) {
            if (ctype_upper($grid[$y][$x])) {
                $label = '';
                $position = null;

                if ($x + 1 < count($grid[$y]) && ctype_upper($grid[$y][$x + 1])) {
                    $label = $grid[$y][$x] . $grid[$y][$x + 1];
                    if ($x + 2 < count($grid[$y]) && $grid[$y][$x + 2] === '.') {
                        $position = [$x + 2, $y];
                    } elseif ($x - 1 >= 0 && $grid[$y][$x - 1] === '.') {
                        $position = [$x - 1, $y];
                    }
                }

                if ($y + 1 < count($grid) && ctype_upper($grid[$y + 1][$x])) {
                    $label = $grid[$y][$x] . $grid[$y + 1][$x];
                    if ($y + 2 < count($grid) && $grid[$y + 2][$x] === '.') {
                        $position = [$x, $y + 2];
                    } elseif ($y - 1 >= 0 && $grid[$y - 1][$x] === '.') {
                        $position = [$x, $y - 1];
                    }
                }

                if ($label && $position) {
                    if (!isset($portals[$label])) {
                        $portals[$label] = [];
                    }
                    $portals[$label][] = $position;
                    $portalPositions[implode(',', $position)] = $label;
                }
            }
        }
    }

    return [$portals, $portalPositions];
}

function bfs($grid, $start, $end, $portals, $portalPositions)
{
    $queue = [[$start[0], $start[1], 0, 0]];
    $visited = [];

    while ($queue) {
        [$x, $y, $steps, $depth] = array_shift($queue);

        if ($x === $end[0] && $y === $end[1] && $depth === 0) {
            return $steps;
        }

        $key = "$x,$y,$depth";
        if (isset($visited[$key])) {
            continue;
        }
        $visited[$key] = true;

        foreach ([[-1, 0], [1, 0], [0, -1], [0, 1]] as [$dx, $dy]) {
            $nx = $x + $dx;
            $ny = $y + $dy;

            if ($grid[$ny][$nx] === '.') {
                $queue[] = [$nx, $ny, $steps + 1, $depth];
            }
        }

        $positionKey = "$x,$y";
        if (isset($portalPositions[$positionKey])) {
            $portal = $portalPositions[$positionKey];
            foreach ($portals[$portal] as $portalExit) {
                if ($portalExit[0] === $x && $portalExit[1] === $y) {
                    continue;
                }

                $isOuterPortal = $x === 2 || $y === 2 || $x === count($grid[0]) - 3 || $y === count($grid) - 3;

                if ($isOuterPortal && $depth === 0) {
                    continue;
                }
                $newDepth = $isOuterPortal ? $depth - 1 : $depth + 1;
                $queue[] = [$portalExit[0], $portalExit[1], $steps + 1, $newDepth];
            }
        }
    }

    return -1;
}

function solveMaze($grid)
{
    [$portals, $portalPositions] = findPortals($grid);
    $start = $portals['AA'][0];
    $end = $portals['ZZ'][0];

    return bfs($grid, $start, $end, $portals, $portalPositions);
}

$inputFile = '20/input.txt';

$grid = parseInput($inputFile);

echo solveMaze($grid) . PHP_EOL;
