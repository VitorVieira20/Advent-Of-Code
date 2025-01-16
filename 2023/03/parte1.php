<?php

$filePath = '03/input.txt';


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

// Receber o grid do input
$grid = parseInputToGrid($filePath);

$sum = 0;

$rowCount = count($grid);
$colCount = count($grid[0]);

for ($i = 0; $i < $rowCount; $i++) {
    $number = 0;
    $hasPart = false;

    for ($j = 0; $j < $colCount; $j++) {
        if (is_numeric($grid[$i][$j])) {
            $number = $number * 10 + (int)$grid[$i][$j];

            // Adjacents
            $dx = [-1, -1, -1, 0, 0, 1, 1, 1];
            $dy = [-1, 0, 1, -1, 1, -1, 0, 1];

            foreach ($dx as $k => $rr) {
                $adjX = $i + $rr;
                $adjY = $j + $dy[$k];

                // See if is in grid
                if ($adjX >= 0 && $adjX < $rowCount && $adjY >= 0 && $adjY < $colCount) {
                    $char = $grid[$adjX][$adjY];
                    if (!is_numeric($char) && $char !== ".") {
                        $hasPart = true;
                    }
                }
            }
        } elseif ($number > 0) {
            
            if ($hasPart) {
                $sum += $number;
            }
            $number = 0;
            $hasPart = false;
        }
    }

    if ($number > 0 && $hasPart) {
        $sum += $number;
    }
}

echo $sum . PHP_EOL;
