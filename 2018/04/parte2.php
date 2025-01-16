<?php

$filePath = "04/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);
sort($lines);

$id = null;
$start = null;
$guards = [];

foreach ($lines as $line) {
    if (preg_match('/\[(\d+)-(\d+)-(\d+) (\d+):(\d+)\] Guard #(\d+) begins shift/', $line, $matches)) {
        $id = $matches[6];
    } elseif (preg_match('/\[(\d+)-(\d+)-(\d+) (\d+):(\d+)\] falls asleep/', $line, $matches)) {
        $start = (int)$matches[5];
    } elseif (preg_match('/\[(\d+)-(\d+)-(\d+) (\d+):(\d+)\] wakes up/', $line, $matches)) {
        $end = (int)$matches[5];

        for ($i = $start; $i < $end; $i++) {
            if (!isset($guards[$id][$i])) {
                $guards[$id][$i] = 0;
            }
            $guards[$id][$i]++;
        }

        $start = $end = null;
    }
}

$sleepiestMinute = null;
$maxMinute = PHP_INT_MIN;
$id = null;

foreach ($guards as $guardId => $minutes) {
    $max = max($minutes);

    if ($max > $maxMinute) {
        $maxMinute = $max;
        $sleepiestMinute = array_search($maxMinute, $minutes);
        $id = $guardId;
    }
}

echo $sleepiestMinute * $id . PHP_EOL;