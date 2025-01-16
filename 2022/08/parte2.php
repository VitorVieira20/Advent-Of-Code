<?php

$filePath = "08/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$map = [];
$visible = 0;
$rows = count($lines);
$cols = strlen($lines[0]);

for ($i = 0; $i < $rows; $i++) {
    for ($j = 0; $j < $cols; $j++) {
        $map[$i][$j] = $lines[$i][$j];

        if ($i == 0 || $i == $rows - 1 || $j == 0 || $j == $cols - 1) {
            $visible++;
        }
    }
}

$score = 0;
for ($i = 0; $i < count($map); $i++) {
    for ($j = 0; $j < count($map[0]); $j++) {

        $scenincScore = getScenicScore($i, $j, $map);

        if ($scenincScore > $score) {
            $score = $scenincScore;
        }
    }
}


function getScenicScore($i, $j, $map)
{
    $up = $down = $left = $right = 0;
    $treeHeight = $map[$i][$j];

    $counter = 0;
    for ($x = $j - 1; $x >= 0; $x--) {
        $counter++;
        if ($map[$i][$x] >= $treeHeight) {
            break;
        }
    }
    $left = $counter;

    $counter = 0;
    for ($x = $j + 1; $x < count($map[0]); $x++) {
        $counter++;
        if ($map[$i][$x] >= $treeHeight) {
            break;
        }
    }
    $right = $counter;

    $counter = 0;
    for ($x = $i - 1; $x >= 0; $x--) {
        $counter++;
        if ($map[$x][$j] >= $treeHeight) {
            break;
        }
    }
    $up = $counter;

    $counter = 0;
    for ($x = $i + 1; $x < count($map); $x++) {
        $counter++;
        if ($map[$x][$j] >= $treeHeight) {
            break;
        }
    }
    $down = $counter;
    return $up * $down * $left * $right;
}

echo $score . PHP_EOL;
