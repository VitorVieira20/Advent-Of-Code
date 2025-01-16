<?php

$filePath = "25/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$total = 0;

foreach ($lines as $line) {
    $coef = 1;
    
    for ($i = strlen($line) - 1; $i >= 0; $i--) {
        $x = $line[$i];
        $total += (strpos("=-012", $x) - 2) * $coef;
        $coef *= 5;
    }
}

$output = "";

while ($total) {
    $rem = $total % 5;
    $total = intdiv($total, 5);
    
    if ($rem <= 2) {
        $output = $rem . $output;
    } else {
        $output = "   =-"[$rem] . $output;
        $total += 1;
    }
}

echo $output . PHP_EOL;