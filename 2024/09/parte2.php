<?php

$filePath = "09/input.txt";

$files = [];
$blanks = [];

$fid = 0;
$pos = 0;


$input = file($filePath, FILE_IGNORE_NEW_LINES)[0];

// Process files and empty spaces
for ($i = 0; $i < strlen($input); $i++) {
    $x = (int)$input[$i];
    if ($i % 2 == 0) {
        if ($x == 0) {
            throw new Exception("unexpected x=0 for file");
        }
        $files[$fid] = [$pos, $x];
        $fid++;
    } else {
        if ($x != 0) {
            $blanks[] = [$pos, $x];
        }
    }
    $pos += $x;
}

// Move files to empty spaces
while ($fid > 0) {
    $fid--;
    list($pos, $size) = $files[$fid];
    
    foreach ($blanks as $i => [$start, $length]) {
        if ($start >= $pos) {
            $blanks = array_slice($blanks, 0, $i);
            break;
        }
        if ($size <= $length) {
            $files[$fid] = [$start, $size];
            if ($size == $length) {
                array_splice($blanks, $i, 1);
            } else {
                $blanks[$i] = [$start + $size, $length - $size];
            }
            break;
        }
    }
}

// Calculate checkSum
$total = 0;
foreach ($files as $fid => [$pos, $size]) {
    for ($x = $pos; $x < $pos + $size; $x++) {
        $total += $fid * $x;
    }
}

echo $total . PHP_EOL;

