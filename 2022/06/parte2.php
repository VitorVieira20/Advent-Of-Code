<?php

$filePath = "06/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);


$len = 0;

foreach ($lines as $line) {
    $buffer = str_split($line);
    for ($i = 0; $i < strlen($line) - 13; $i++) {
        $substring = substr($line, $i, 14);
        
        if (count(array_unique(str_split($substring))) === 14) {
            $len = $i + 14;
            break;
        }
    }
}


echo $len . PHP_EOL;