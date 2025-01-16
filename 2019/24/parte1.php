<?php

$inputFile = '24/input.txt';

function calculateBiodiversity($grid)
{
    $biodiversity = 0;
    $rows = count($grid);
    $cols = count($grid[0]);

    for ($y = 0; $y < $rows; $y++) {
        for ($x = 0; $x < $cols; $x++) {
            if ($grid[$y][$x] == '#') {
                $biodiversity += pow(2, ($x + 5 * $y));
            }
        }
    }

    return $biodiversity;
}

function evolve($grid)
{
    $newGrid = $grid;
    $rows = count($grid);
    $cols = count($grid[0]);

    for ($y = 0; $y < $rows; $y++) {
        for ($x = 0; $x < $cols; $x++) {
            $bugCount = 0;
            $directions = [[-1, 0], [1, 0], [0, -1], [0, 1]];

            foreach ($directions as $direction) {
                $nx = $x + $direction[0];
                $ny = $y + $direction[1];

                if ($nx >= 0 && $nx < $cols && $ny >= 0 && $ny < $rows) {
                    if ($grid[$ny][$nx] == '#') {
                        $bugCount++;
                    }
                }
            }

            if ($grid[$y][$x] == '#' && $bugCount != 1) {
                $newGrid[$y][$x] = '.';
            } elseif ($grid[$y][$x] == '.' && ($bugCount == 1 || $bugCount == 2)) {
                $newGrid[$y][$x] = '#';
            }
        }
    }

    return $newGrid;
}

function stateHasBeenSeen($state, $history)
{
    return in_array($state, $history);
}

$input = file_get_contents($inputFile);

$grid = array_map('str_split', explode("\n", trim($input)));
$history = [];

while (true) {
    $state = implode('', array_map('implode', $grid)); // Transforma o grid em string para fácil comparação
    if (stateHasBeenSeen($state, $history)) {
        echo calculateBiodiversity($grid) . PHP_EOL;
        break;
    }

    $history[] = $state;

    $grid = evolve($grid);
}
