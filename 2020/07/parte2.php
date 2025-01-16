<?php

$filePath = "07/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$bags = [];

foreach ($lines as $line) {
    preg_match('/^(.+?) bags contain (.+)\.$/', $line, $matches);
    $outerBag = $matches[1];
    $contents = $matches[2];

    $bags[$outerBag] = [];

    if ($contents !== 'no other bags') {
        preg_match_all('/(\d+) (.+?) bag[s]?/', $contents, $innerMatches, PREG_SET_ORDER);

        foreach ($innerMatches as $innerMatch) {
            $quantity = (int)$innerMatch[1];
            $innerBag = $innerMatch[2];
            $bags[$outerBag][$innerBag] = $quantity;
        }
    }
}

function countBagsInside($bag, $bags) {
    if (empty($bags[$bag])) {
        return 0;
    }

    $total = 0;

    foreach ($bags[$bag] as $innerBag => $quantity) {
        $total += $quantity + $quantity * countBagsInside($innerBag, $bags);
    }

    return $total;
}

$totalBags = countBagsInside('shiny gold', $bags);

echo $totalBags . PHP_EOL;
