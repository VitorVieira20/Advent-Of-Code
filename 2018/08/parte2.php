<?php

$filePath = "08/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$numbers = array_map('intval', explode(' ', trim($lines[0])));

function calculateNodeValue(&$numbers)
{
    $numChildren = array_shift($numbers);
    $numMetadata = array_shift($numbers);

    $childrenValues = [];

    for ($i = 0; $i < $numChildren; $i++) {
        $childrenValues[] = calculateNodeValue($numbers);
    }

    $metadata = [];
    $nodeValue = 0;

    for ($i = 0; $i < $numMetadata; $i++) {
        $metadataEntry = array_shift($numbers);
        $metadata[] = $metadataEntry;

        if ($numChildren === 0) {
            $nodeValue += $metadataEntry;
        } else {
            $childIndex = $metadataEntry - 1;
            if (isset($childrenValues[$childIndex])) {
                $nodeValue += $childrenValues[$childIndex];
            }
        }
    }

    return $nodeValue;
}

$rootValue = calculateNodeValue($numbers);

echo $rootValue . PHP_EOL;