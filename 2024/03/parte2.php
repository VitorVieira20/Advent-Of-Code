<?php

$filePath = '03/input.txt';

if (!file_exists($filePath)) {
    throw new Exception("Error: Unable to open the file.");
}


$file = fopen($filePath, 'r');

$sum = 0;
$enabled = true;  // Trackswheter mul operations should be executed

while (($line = fgets($file)) !== false) {
    $i = 0; 

    while ($i < strlen($line)) {

        // Check for `do()` command to enable operations
        if (substr($line, $i, 4) === "do()") {
            $enabled = true;
            $i += 4;
        }

        // Check for `don't()` command to disable operations
        elseif (substr($line, $i, 7) === "don't()") {
            $enabled = false;
            $i += 7;
        }

        // Match and process `mul(x, y)` only if enabled
        elseif (preg_match('/^mul\((\d{1,3}),\s*(\d{1,3})\)/', substr($line, $i), $match)) {
            if ($enabled) { 
                $x = (int)$match[1];
                $y = (int)$match[2];
                $sum += (int)$match[1] * (int)$match[2];
            }
            $i += strlen($match[0]);
        } else {
            $i++;
        }
    }
}

fclose($file);

echo $sum . PHP_EOL;
