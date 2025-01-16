<?php

$filePath = "09/input.txt";

$input = file($filePath, FILE_IGNORE_NEW_LINES)[0];
$disk = [];
$index = 0;

// Create array disk
for ($i = 0; $i < strlen($input); $i++) {
    $x = (int) $input[$i];
    if ($i % 2 == 0) {
        $disk = array_merge($disk, array_fill(0, $x, $index));
        $index++;
    } else {
        $disk = array_merge($disk, array_fill(0, $x, -1));
    }
}


// Find blank spaces indexes
$blanks = [];
foreach ($disk as $index => $value) {
    if ($value === -1) {
        $blanks[] = $index;
    }
}

// Fill blank spaces
foreach ($blanks as $i) {
    while (end($disk) === -1) {
        array_pop($disk);
    }

    if (count($disk) <= $i) {
        break;
    }

    $disk[$i] = array_pop($disk);
}

// Calculate checksum
$checksum = 0;
foreach ($disk as $i => $value) {
    $checksum += $i * $value;
}

echo $checksum . PHP_EOL;
