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

$grid = parseInputToGrid($filePath);

$rowCount = count($grid);
$colCount = count($grid[0]);

$nums = [];

for ($i = 0; $i < $rowCount; $i++) {
    $gears = [];
    $number = 0;
    $hasPart = false;

    for ($j = 0; $j < $colCount; $j++) {
        if (is_numeric($grid[$i][$j])) {
            $number = $number * 10 + (int)$grid[$i][$j];

            $dx = [-1, 0, 1];
            $dy = [-1, 0, 1];

            foreach ($dx as $dxVal) {
                foreach ($dy as $dyVal) {
                    $adjX = $i + $dxVal;
                    $adjY = $j + $dyVal;

                    if ($adjX >= 0 && $adjX < $rowCount && $adjY >= 0 && $adjY < $colCount) {
                        $char = $grid[$adjX][$adjY];

                        // See if is a Gear
                        if ($char == "*") {
                            $gears[] = [$adjX, $adjY];
                        }
                    }
                }
            }
        } elseif ($number > 0) {

            // Add number to gears
            foreach ($gears as $gear) {
                $gearKey = implode(",", $gear);

                // If that gear already associated to a number and the number is different
                if (isset($nums[$gearKey])) {
                    if (!in_array($number, $nums[$gearKey])) {
                        $nums[$gearKey][] = $number;
                    }
                } else {
                    $nums[$gearKey] = [$number];
                }
            }

            $number = 0;
            $gears = [];
        }
    }
}


$sum = 0;

// Calculate Gear Ratios
foreach ($nums as $values) {
    if (count($values) == 2) {
        $sum += $values[0] * $values[1];
    }
}

echo $sum . PHP_EOL;
