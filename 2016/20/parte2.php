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

$allowedCount = 0;
if ($mergedRanges[0][0] > 0) {
    $allowedCount += $mergedRanges[0][0];
}

for ($i = 0; $i < count($mergedRanges) - 1; $i++) {
    $currentEnd = $mergedRanges[$i][1];
    $nextStart = $mergedRanges[$i + 1][0];

    if ($nextStart > $currentEnd + 1) {
        $allowedCount += $nextStart - $currentEnd - 1;
    }
}

$lastEnd = $mergedRanges[count($mergedRanges) - 1][1];
if ($lastEnd < 4294967295) {
    $allowedCount += 4294967295 - $lastEnd;
}

echo $allowedCount  . PHP_EOL;
