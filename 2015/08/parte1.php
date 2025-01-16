<?php

$filePath = "08/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$totalCodeLength = 0;
$totalMemoryLength = 0;

foreach ($lines as $line) {
    $totalCodeLength += strlen($line);

    $memoryString = eval("return $line;");

    $totalMemoryLength += strlen($memoryString);
}

echo $totalCodeLength - $totalMemoryLength . PHP_EOL;