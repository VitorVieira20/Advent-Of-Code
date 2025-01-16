<?php

$filePath = "04/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$secretKey = $lines[0];
$number = 0;

while (true) {
    $input = $secretKey . $number;
    
    $hash = md5($input);
    
    if (substr($hash, 0, 6) === "000000") {
        echo $number . PHP_EOL;
        break;
    }
    
    $number++;
}
