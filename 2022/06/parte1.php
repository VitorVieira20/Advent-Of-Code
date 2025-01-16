<?php

$filePath = "06/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);


$len = 0;

foreach ($lines as $line) {
    $buffer = str_split($line);
    for ($i = 0; $i < strlen($line) - 3; $i++) {
        $substring = substr($line, $i, 4);
        
        if (count(array_unique(str_split($substring))) === 4) {
            $len = $i + 4;
            break;
        }
    }
}


echo $len . PHP_EOL;