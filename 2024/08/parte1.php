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
function isWithinBounds($row, $col, $rows, $cols) {
    return $row >= 0 && $row < $rows && $col >= 0 && $col < $cols;
}

// Calculate antinodes
function calculateAntinodes($a, $b, $rows, $cols) {
    $antinodes = [];

    // Antennas coordinates
    $rowA = $a[0];
    $colA = $a[1];
    $rowB = $b[0];
    $colB = $b[1];

    // Distance between antennas
    $diffRow = $rowB - $rowA;
    $diffCol = $colB - $colA;

    // Anitnodes Calculation
    $antinode1Row = $rowA - $diffRow;
    $antinode1Col = $colA - $diffCol;

    $antinode2Row = $rowB + $diffRow;
    $antinode2Col = $colB + $diffCol;

    if (isWithinBounds($antinode1Row, $antinode1Col, $rows, $cols)) {
        $key = "$antinode1Row,$antinode1Col";
        $antinodes[$key] = true;
    }
    if (isWithinBounds($antinode2Row, $antinode2Col, $rows, $cols)) {
        $key = "$antinode2Row,$antinode2Col";
        $antinodes[$key] = true;
    }

    return $antinodes;
}

// Process antinodes
$antinodes = [];

foreach ($antennas as $frequency => $positions) {
    for ($i = 0; $i < count($positions) - 1; $i++) {
        for ($j = $i + 1; $j < count($positions); $j++) {
            $antinodes += calculateAntinodes($positions[$i], $positions[$j], $rows, $cols);
        }
    }
}

echo count($antinodes) . PHP_EOL;
