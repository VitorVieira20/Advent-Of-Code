<?php

$filePath = '06/input.txt';

$directions = [
    "UP" => [-1, 0],
    "RIGHT" => [0, 1],
    "DOWN" => [1, 0],
    "LEFT" => [0, -1],
];

// Parse input data in to a big grid
function parseInputToGrid($filePath) {
    if (!file_exists($filePath)) {
        throw new Exception("Error: Unable to open the file.");
    }
    
    $file = fopen($filePath, 'r');

    $grid = [];
    $row = 0;
    while (($line = fgets($file)) !== false) {
        $line = trim($line);
        $grid[$row] = str_split($line);
        $row++;
    }
    
    fclose($file);

    return $grid;
}

// Get guard initial direction an position
function getInitialDirectionAndPosition($grid) {
    foreach ($grid as $rowIndex => $row) {
        foreach ($row as $colIndex => $cell) {
            if (in_array($cell, ["^", ">", "v", "<"])) {
                $directionMap = [
                    "^" => "UP",
                    ">" => "RIGHT",
                    "v" => "DOWN",
                    "<" => "LEFT",
                ];
                return [$rowIndex, $colIndex, $directionMap[$cell]];
            }
        }
    }
}

function turnRight($currentDirection) {
    $order = ["UP", "RIGHT", "DOWN", "LEFT"];
    $index = array_search($currentDirection, $order);
    return $order[($index + 1) % 4];
}

$grid = parseInputToGrid($filePath);

[$x, $y, $direction] = getInitialDirectionAndPosition($grid);

$visited = [];
$count = 0;

// While guard is in the map
while ($x >= 0 && $x < count($grid) && $y >= 0 && $y < count($grid[0])) {
    
    // Store visited cell
    $key = "$x,$y,$";
    if (!isset($visited[$key])) {
        $visited[$key] = true;
        $count++;
    }

    // Next position
    [$dx, $dy] = $directions[$direction];
    $nextX = $x + $dx;
    $nextY = $y + $dy;

    // See if has an obstacle
    if (isset($grid[$nextX][$nextY]) && $grid[$nextX][$nextY] === "#") {
        $direction = turnRight($direction);
    } else {
        $x = $nextX;
        $y = $nextY;
    }
}


echo $count . PHP_EOL;