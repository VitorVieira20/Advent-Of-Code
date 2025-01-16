<?php

$filePath = "08/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$instructions = [];

foreach ($lines as $line) {
    if (preg_match('/rect (\d+)x(\d+)/', $line, $matches)) {
        $instructions[] = ['rect', $matches[1], $matches[2]];
    } elseif (preg_match('/rotate row y=(\d+) by (\d+)/', $line, $matches)) {
        $instructions[] = ['row', $matches[1], $matches[2]];
    } elseif (preg_match('/rotate column x=(\d+) by (\d+)/', $line, $matches)) {
        $instructions[] = ['col', $matches[1], $matches[2]];
    }
}

$rows = 6;
$cols = 50;

$grid = array_fill(0, $rows, array_fill(0, $cols, '.'));

function execute($instruction, $grid)
{
    $gridCopy = $grid;
    $type = $instruction[0];

    switch ($type) {
        case "rect":
            for ($i = 0; $i < $instruction[2]; $i++) {
                for ($j = 0; $j < $instruction[1]; $j++) {
                    $gridCopy[$i][$j] = '#';
                }
            }
            break;  
        case "row":
            $rowIndex = $instruction[1];
            $shiftAmount = $instruction[2];
            $rowLength = count($gridCopy[$rowIndex]);

            $newRow = [];
            for ($j = 0; $j < $rowLength; $j++) {
                $newIndex = ($j - $shiftAmount + $rowLength) % $rowLength;
                $newRow[$j] = $gridCopy[$rowIndex][$newIndex];
            }

            $gridCopy[$rowIndex] = $newRow;
            break;
        case "col":
            $colIndex = $instruction[1];
            $shiftAmount = $instruction[2];
            $colLength = count($gridCopy);

            $newCol = [];
            for ($i = 0; $i < $colLength; $i++) {
                $newIndex = ($i - $shiftAmount + $colLength) % $colLength;
                $newCol[$i] = $gridCopy[$newIndex][$colIndex];
            }

            for ($i = 0; $i < $colLength; $i++) {
                $gridCopy[$i][$colIndex] = $newCol[$i];
            }
            break;
    }

    return $gridCopy;
}

foreach ($instructions as $instruction) {
    $grid = execute($instruction, $grid);
}

for ($i = 0; $i < $rows; $i++) {
    for ($j = 0; $j < $cols; $j++) {
        if (($j + 1) % 5 == 0) {
            echo $grid[$i][$j] . "     ";
        } else {
            echo $grid[$i][$j] . " ";
        }
    }

    echo PHP_EOL;
}