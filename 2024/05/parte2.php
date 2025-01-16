<?php

$filePath = '05/input.txt';

// Parse Input file and return an array of rules and an array of updates
function parseFile(string $filePath) {
    $rules = [];
    $updates = [];
    $isUpdates = false;

    if (!file_exists($filePath)) {
        throw new Exception("Error: Unable to open the file.");
    }

    $file = fopen($filePath, 'r');

    while (($line = fgets($file)) !== false) {
        $line = trim($line);

        if ($line === '') {
            $isUpdates = true;
            continue;
        }

        if ($isUpdates) {
            $updates[] = $line;
        } else {
            storeRule($line, $rules);
        }
    }

    fclose($file);

    return [$rules, $updates];
}


// Store rules as a key value array
function storeRule(string $line, array &$rules) {
    if (strpos($line, '|') !== false) {
        $splitedRule = explode('|', $line);
        
        // Store rules as a key value array
        if (count($splitedRule) === 2) {
            $key = trim($splitedRule[0]);
            $value = trim($splitedRule[1]);

            if (!isset($rules[$key])) {
                $rules[$key] = [];
            }
            $rules[$key][] = $value;
        }
    }
}

// Validate a given update
function validate(array $pages, array $rules) {

    // Iterate throught array backwards
    for ($i = count($pages) - 1; $i >= 0; $i--) {

        // If has any rule check validation
        if (array_key_exists($pages[$i], $rules)) {

            // Iterate throught remanining elementd to check the rule
            for ($j = $i - 1; $j >= 0; $j--) {

                // If has any value returns false
                if (in_array($pages[$j], $rules[$pages[$i]])) {
                    return false;
                }
            }
        }
    }
    return true;
}

// Sort pages to correct order
function sortPages(array $pages, array $rules) {
    $changed = true;

    // Keep iterating until change be false
    while ($changed) {
        $changed = false;

        for ($i = 0; $i < count($pages) - 1; $i++) {
            $current = $pages[$i];
            $next = $pages[$i + 1];

            // Veify is as any sort to be applied
            if (isset($rules[$next]) && in_array($current, $rules[$next])) {

                // Switch wrong elements
                $pages[$i] = $next;
                $pages[$i + 1] = $current;
                $changed = true;
            }
        }
    }

    return $pages;
}

if (!file_exists($filePath)) {
    throw new Exception("Couldn't open the file.");
}

[$rules, $updates] = parseFile($filePath);

$sum = 0;

foreach($updates as $update) {
    $pages = explode(',', $update);

    if (!validate($pages, $rules)) {
        $sortedPages = sortPages($pages, $rules);

        // Get middle value
        $index = floor((count($sortedPages) - 1) / 2);
        $sum += $sortedPages[$index];
    }
}

echo $sum . PHP_EOL;

