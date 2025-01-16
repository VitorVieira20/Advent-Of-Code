<?php

$filePath = '04/input.txt';

// Parse Input file and return a grid o letters
function parseFile(string $filePath) {

    if (!file_exists($filePath)) {
        throw new Exception("Error: Unable to open the file.");
    }

    $file = fopen($filePath, 'r');

    $grid = [];

    while (($line = fgets($file)) !== false) {

        $line = trim($line);
        $lineArray = str_split($line);
        $grid[] = $lineArray;
    }

    fclose($file);

    return $grid;
}

// Pefrom a regex to validate XMAS or SAMX string
function countXmas(string $string) {
    $total = 0;

    preg_match_all('/XMAS/', $string, $matches);
    $total += count($matches[0]);

    preg_match_all('/SAMX/', $string, $matches);
    $total += count($matches[0]);

    return $total;
}

// Count horizontal matches
function countHorizontalMatches($grid) {
    $count = 0;

    foreach ($grid as $row) {
        $lineString = implode('', $row);
        $count += countXmas($lineString);
    }

    return $count;
}


// Count vertical matches 
function countVerticalMatches($grid, $columnCount, $rowCount) {
    $count = 0;

    for ($col = 0; $col < $columnCount; $col++) {
        $columnString = '';
        for ($row = 0; $row < $rowCount; $row++) {
            $columnString .= $grid[$row][$col];
        }
        $count += countXmas(string: $columnString);
    }

    return $count;
}


// Count diagonal matches
function countDiagonalMatches($grid, $columnCount, $rowCount) {
    $count = 0;

    // Diagonals (↘)
    for ($start = 0; $start < $rowCount + $columnCount - 1; $start++) {
        $diagonalString = '';
        for ($row = 0; $row < $rowCount; $row++) {
            $col = $start - $row;
            if ($col >= 0 && $col < $columnCount) {
                $diagonalString .= $grid[$row][$col];
            }
        }
        if (!empty($diagonalString)) {
            $count += countXmas($diagonalString);
        }
    }

    // Diagonals (↙)
    for ($start = -($rowCount - 1); $start < $columnCount; $start++) {
        $diagonalString = '';
        for ($row = 0; $row < $rowCount; $row++) {
            $col = $start + $row;
            if ($col >= 0 && $col < $columnCount) {
                $diagonalString .= $grid[$row][$col];
            }
        }
        if (!empty($diagonalString)) {
            $count += countXmas($diagonalString);
        }
    }

    return $count;
}


// Receive a 3x3 grid and check of the X-MAS is in there
function checkXmasX($grid) {
    if ($grid[1][1] !== 'A') {
        return false;
    }

    $diagonal1 = $grid[0][0] . $grid[1][1] . $grid[2][2];
    $diagonal2 = $grid[2][0] . $grid[1][1] . $grid[0][2];

    $validPatterns = ['MAS', 'SAM'];

    return in_array($diagonal1, $validPatterns) && in_array($diagonal2, $validPatterns);
}

// Receive full grid and perform the 3x3 sub grid validation
function countAllXs($grid, $columnCount, $rowCount) {
    $count = 0;

    for ($col = 0; $col < $columnCount - 2; $col++) {
        for ($row = 0; $row < $rowCount - 2; $row++) {
            
            $subGrid = [];
            for ($i = 0; $i < 3; $i++) {
                for ($j = 0; $j < 3; $j++) {
                    $subGrid[$i][$j] = $grid[$row + $i][$col + $j];
                }
            }
    
            if (checkXmasX($subGrid)) {
                $count++;
            }
        }
    }

    return $count;
}

if (!file_exists($filePath)) {
    throw new Exception("Couldn't open the file.");
}

$grid = parseFile($filePath);
$columnCount = count($grid[0]);
$rowCount = count($grid);

$horizontalCount = countHorizontalMatches(($grid));
$verticalCount = countVerticalMatches($grid, $columnCount, $rowCount);
$diagonalCount = countDiagonalMatches($grid, $columnCount, $rowCount);


$totalCount = $horizontalCount + $verticalCount + $diagonalCount;

echo $totalCount . PHP_EOL;

