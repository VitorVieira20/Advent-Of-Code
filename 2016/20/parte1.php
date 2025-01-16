<?php

$filePath = "20/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$ranges = [];

foreach ($lines as $line) {
    [$begin, $end] = explode('-', $line);
    $ranges[] = [(int)$begin, (int)$end];
}

usort($ranges, function($a, $b) {
    return $a[0] <=> $b[0] ?: $a[1] <=> $b[1];
});

$mergedRanges = [];
$currentRange = $ranges[0];

foreach ($ranges as $range) {
    if ($range[0] <= $currentRange[1] + 1) {
        $currentRange[1] = max($currentRange[1], $range[1]);
    } else {
        $mergedRanges[] = $currentRange;
        $currentRange = $range;
    }
}
$mergedRanges[] = $currentRange;

$lowestUnblocked = null;
if ($mergedRanges[0][0] > 0) {
    $lowestUnblocked = 0;
} else {
    foreach ($mergedRanges as $i => $range) {
        if (isset($mergedRanges[$i + 1])) {
            if ($range[1] + 1 < $mergedRanges[$i + 1][0]) {
                $lowestUnblocked = $range[1] + 1;
                break;
            }
        }
    }
    if ($lowestUnblocked === null) {
        $lowestUnblocked = $mergedRanges[count($mergedRanges) - 1][1] + 1;
    }
}

echo $lowestUnblocked . PHP_EOL;
