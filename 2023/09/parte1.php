<?php

$filePath = "09/input.txt";

// Read all lines from the input file
$lines = file($filePath, FILE_IGNORE_NEW_LINES);

// Initialize a variable to store the total sum
$totalSum = 0;

// Iterate over each line, starting from line 2 (index 2)
for ($lineIndex = 0; $lineIndex < count($lines); $lineIndex++) {
    $line = $lines[$lineIndex];
    $history = explode(" ", $line);

    $oasis = [];
    $oasis[] = $history;

    $end = false;
    $currentSequence = $history;

    // Generate sequences until all values are zero
    while (!$end) {
        $sequence = [];
        for ($i = 0; $i < count($currentSequence) - 1; $i++) {
            array_push($sequence, ($currentSequence[$i + 1] - $currentSequence[$i]));
        }

        $oasis[] = $sequence;
        $currentSequence = $sequence;
        $end = checkIfAllZeros($sequence);
    }

    $index = count($oasis) - 1;
    array_push($oasis[$index], 0);

    // Perform the reverse sum to populate the top-level sequence
    for ($i = 0; $i < count($oasis); $i++) {
        $currentSequence = $oasis[$index];
        if (isset($oasis[$index - 1])) {
            $previousSequence = $oasis[$index - 1];

            $currentSequenceLen = count($currentSequence) - 1;
            $previousSequenceLen = count($previousSequence) - 1;

            $value = $previousSequence[$currentSequenceLen] + $currentSequence[$currentSequenceLen];

            array_unshift($oasis[$index - 1], $value);
        }

        $index--;
    }

    // Add the result of the current line to the total sum
    $index = count($oasis[0]) - 1;
    $totalSum += $oasis[0][$index];
}

// Output the total sum
echo $totalSum . PHP_EOL;


function checkIfAllZeros($sequence) {
    foreach ($sequence as $number) {
        if ($number !== 0) {
            return false;
        }
    }

    return true;
}
