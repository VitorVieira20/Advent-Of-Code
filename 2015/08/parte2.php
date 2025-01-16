<?php

$filePath = "08/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$totalCodeLength = 0;
$totalEncodedLength = 0;

foreach ($lines as $line) {
    $totalCodeLength += strlen($line);

    $encodedString = '"' . addcslashes($line, "\\\"") . '"';

    $totalEncodedLength += strlen($encodedString);
}

echo $totalEncodedLength - $totalCodeLength . PHP_EOL;