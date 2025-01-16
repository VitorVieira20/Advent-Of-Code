<?php

$filePath = "08/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

// Input Grid
$rows = count($lines);
$cols = strlen($lines[0]);

// Map all antennas
$antennas = [];

for ($i = 0; $i < $rows; $i++) {
    for ($j = 0; $j < $cols; $j++) {
        if ($lines[$i][$j] !== ".") {
            $antennas[$lines[$i][$j]][] = [$i, $j];
        }
    }
}

// See if is in bounds
function isWithinBounds($row, $col, $rows, $cols)
{
    return $row >= 0 && $row < $rows && $col >= 0 && $col < $cols;
}

// Calculate antinodes
function calculateAntinodes($a, $b, $rows, $cols)
{
    $antinodes = [];

    // Antennas coordinates
    $antinode1Row = $a[0];
    $antinode1Col = $a[1];
    $antinode2Row = $b[0];
    $antinode2Col = $b[1];

    // Distance between antennas
    $diffRow = $antinode2Row - $antinode1Row;
    $diffCol = $antinode2Col - $antinode1Col;

    // Anitnodes Calculation
    // While is in the grid keep adding antinodes
    while (isWithinBounds($antinode1Row, $antinode1Col, $rows, $cols) || isWithinBounds($antinode2Row, $antinode2Col, $rows, $cols)) {
        $antinode1Row = $antinode1Row - $diffRow;
        $antinode1Col = $antinode1Col - $diffCol;

        if (isWithinBounds($antinode1Row, $antinode1Col, $rows, $cols)) {
            $key = "$antinode1Row,$antinode1Col";
            $antinodes[$key] = true;
        }

        $antinode2Row = $antinode2Row + $diffRow;
        $antinode2Col = $antinode2Col + $diffCol;

        if (isWithinBounds($antinode2Row, $antinode2Col, $rows, $cols)) {
            $key = "$antinode2Row,$antinode2Col";
            $antinodes[$key] = true;
        }
    }

    return $antinodes;
}

// Process antinodes
$antinodes = [];

foreach ($antennas as $frequency => $positions) {
    if (count($antennas) > 1) {
        for ($i = 0; $i < count($positions) - 1; $i++) {
            for ($j = $i + 1; $j < count($positions); $j++) {
                $antinodes += calculateAntinodes($positions[$i], $positions[$j], $rows, $cols);
            }
        }

        foreach ($positions as [$r, $c]) {
            $key = "$r,$c";
            $antinodes[$key] = true;
        }
    }
}

$antinodesCount = count($antinodes);

echo $antinodesCount . PHP_EOL;
