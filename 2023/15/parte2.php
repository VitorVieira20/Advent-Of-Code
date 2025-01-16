<?php

$filePath = "15/input.txt";

function getHashedString(string $string){
    $char = str_split($string);

    $currentValue = 0;
    for ($i = 0; $i < count($char); $i++) {
         $ascii = ord($char[$i]);
         $currentValue += $ascii;
         $currentValue *= 17;
         $currentValue %= 256;
    }

    return $currentValue;
}


// Insert lens
function insertIntoBox(&$boxes, $boxIndex, $label, $focalLength) {
    foreach ($boxes[$boxIndex] as &$lens) {
        if ($lens[0] === $label) {
            $lens[1] = $focalLength;
            return;
        }
    }

    $boxes[$boxIndex][] = [$label, $focalLength];
}

// Remove lens
function removeFromBox(&$boxes, $boxIndex, $label) {
    foreach ($boxes[$boxIndex] as $index => $lens) {
        if ($lens[0] === $label) {
            array_splice($boxes[$boxIndex], $index, 1);
            return;
        }
    }
}

// Calculate focusing power
function calculateFocusingPower($boxes) {
    $total = 0;

    foreach ($boxes as $key => $value) {

        $sum = 0;
        for ($i = 0; $i < count($value); $i++){
            $sum += ($key + 1) * ($i + 1) * $value[$i][1] ;
        }
    
        $total += $sum;
    }

    return $total;
}


$lines = explode(",", file($filePath, FILE_IGNORE_NEW_LINES)[0]);

$boxes = array_fill(0, 256, []);

foreach ($lines as $string) {
    if (preg_match('/=/', $string)) {
        [$label, $focalLength] = explode("=", $string);
        $boxIndex = getHashedString($label);

        insertIntoBox($boxes, $boxIndex, $label, $focalLength);
    } else {
        [$label] = explode("-", $string);
        $boxIndex = getHashedString($label);

        removeFromBox($boxes, $boxIndex, $label);
    }
}

$total = calculateFocusingPower($boxes);

echo $total . PHP_EOL;