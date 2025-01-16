<?php

$filePath = "11/input.txt";

// Create inital map based on input file
function createInitialMap($filePath)
{
    $lines = file($filePath, FILE_IGNORE_NEW_LINES);

    $rows = count($lines);
    $cols = strlen($lines[0]);

    $initialMap = [];

    for ($i = 0; $i < $rows; $i++) {
        for ($j = 0; $j < $cols; $j++) {
            $initialMap[$i][$j] = $lines[$i][$j];
        }
    }

    return [$initialMap, $rows, $cols];
}

// Check empty rows
function checkEmptyRows($map, $rows, $cols)
{
    $emptyRows = [];
    for ($i = 0; $i < $rows; $i++) {
        $isEmpty = true;

        for ($j = 0; $j < $cols; $j++) {
            if ($map[$i][$j] === "#") {
                $isEmpty = false;
                break;
            }
        }

        if ($isEmpty) {
            $emptyRows[] = $i;
        }
    }

    return $emptyRows;
}

// Check empty columns
function checkEmptyCols($map, $rows, $cols)
{
    $emptyCols = [];
    for ($j = 0; $j < $cols; $j++) {
        $isEmpty = true;

        for ($i = 0; $i < $rows; $i++) {
            if ($map[$i][$j] === "#") {
                $isEmpty = false;
                break;
            }
        }

        if ($isEmpty) {
            $emptyCols[] = $j;
        }
    }

    return $emptyCols;
}

function sumLengths($points, $emptyRows, $emptyCols, $scale)
{
    $total = 0;

    for ($i = 0; $i < count($points); $i++) {
        list($r1, $c1) = $points[$i];

        for ($j = 0; $j < $i; $j++) {
            list($r2, $c2) = $points[$j];

            for ($r = min($r1, $r2); $r < max($r1, $r2); $r++) {
                $total += in_array($r, $emptyRows) ? $scale : 1;
            }


            for ($c = min($c1, $c2); $c < max($c1, $c2); $c++) {
                $total += in_array($c, $emptyCols) ? $scale : 1;
            }
        }
    }

    return $total;
}

[$initialMap, $rows, $cols] = createInitialMap($filePath);

$emptyRows = checkEmptyRows($initialMap, $rows, $cols);

$emptyCols = checkEmptyCols($initialMap, $rows, $cols);


// Galxaxy coordinates
$points = [];
for ($r = 0; $r < $rows; $r++) {
    for ($c = 0; $c < $cols; $c++) {
        if ($initialMap[$r][$c] === "#") {
            $points[] = [$r, $c];
        }
    }
}

$total = 0;
$scale = 1000000;

$total = sumLengths($points, $emptyRows, $emptyCols, $scale);

echo $total . PHP_EOL;


