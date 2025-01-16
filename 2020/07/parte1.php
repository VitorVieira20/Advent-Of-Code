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

$final = [];
$search = ['shiny gold'];

while (!empty($search)) {
    $nextSearch = [];
    
    foreach ($bags as $bag => $content) {
        foreach ($search as $target) {
            if (isset($content[$target])) {
                if (!isset($final[$bag])) {
                    $final[$bag] = true;
                    $nextSearch[] = $bag;
                }
            }
        }
    }

    $search = $nextSearch;
}

echo count($final) . PHP_EOL;
