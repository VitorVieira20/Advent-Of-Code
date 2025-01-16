<?php

$filePath = "25/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

preg_match('/row (\d+), column (\d+)/', $lines[0], $matches);

$row = $matches[1];
$col = $matches[2];
$base = 20151125;
$first = 252533;
$mod = 33554393;

$targetIndex = (pow($row + $col - 1, 2) + $row + $col - 1) / 2 - (($row + $col - 1) - $col);

$result = $base;

for ($i = 1; $i < $targetIndex; $i++) {
  $result = ($result * $first) % $mod;
}

echo $result . PHP_EOL;