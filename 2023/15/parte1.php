<?php

$filePath = "15/input.txt";

$lines = explode(",", file($filePath, FILE_IGNORE_NEW_LINES)[0]);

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


$sum = 0;
foreach ($lines as $string) {
    $hashedValue = getHashedString($string);
    $sum += $hashedValue;
}

echo $sum . PHP_EOL;