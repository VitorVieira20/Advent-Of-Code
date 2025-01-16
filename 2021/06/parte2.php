<?php

$filePath = "06/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES)[0];

$fishStates = array_fill(0, 9, 0);

foreach (explode(',', $lines) as $fish) {
    $fishStates[(int)$fish]++;
}

$days = 256;

for ($i = 0; $i < $days; $i++) {
    $newFish = $fishStates[0];

    for ($state = 0; $state < 8; $state++) {
        $fishStates[$state] = $fishStates[$state + 1];
    }

    $fishStates[6] += $newFish;

    $fishStates[8] = $newFish;
}

$totalFish = array_sum($fishStates);

echo $totalFish . PHP_EOL;