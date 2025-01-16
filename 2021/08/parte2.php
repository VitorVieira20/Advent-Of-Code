<?php

$filePath = "08/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$total = 0;

foreach ($lines as $line) {
    [$patterns, $output] = explode(' | ', $line);
    $patterns = explode(' ', $patterns);
    $output = explode(' ', $output);

    $patterns = array_map(fn($p) => sortString($p), $patterns);
    $output = array_map(fn($o) => sortString($o), $output);

    $map = [];
    foreach ($patterns as $pattern) {
        switch (strlen($pattern)) {
            case 2: $map[1] = $pattern; break;
            case 3: $map[7] = $pattern; break;
            case 4: $map[4] = $pattern; break;
            case 7: $map[8] = $pattern; break;
        }
    }

    foreach ($patterns as $pattern) {
        $len = strlen($pattern);
        if ($len === 5) {
            if (containsAll($pattern, $map[1])) {
                $map[3] = $pattern;
            } elseif (commonSegments($pattern, $map[4]) === 3) {
                $map[5] = $pattern;
            } else {
                $map[2] = $pattern;
            }
        } elseif ($len === 6) {
            if (containsAll($pattern, $map[4])) {
                $map[9] = $pattern;
            } elseif (containsAll($pattern, $map[1])) {
                $map[0] = $pattern;
            } else {
                $map[6] = $pattern;
            }
        }
    }

    $map = array_flip($map);

    $decodedValue = '';
    foreach ($output as $digit) {
        $decodedValue .= $map[$digit];
    }

    $total += (int)$decodedValue;
}

echo $total . PHP_EOL;

function sortString($string) {
    $chars = str_split($string);
    sort($chars);
    return implode('', $chars);
}

function containsAll($haystack, $needle) {
    return empty(array_diff(str_split($needle), str_split($haystack)));
}

function commonSegments($a, $b) {
    return count(array_intersect(str_split($a), str_split($b)));
}