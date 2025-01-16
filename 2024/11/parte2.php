<?php

$filePath = "11/input.txt";

// Change the stone engraved number at one blink
function changeStoneAtBlink($stone)
{
    if ($stone == 0) {
        return 1;
    }

    $split = str_split($stone);
    if (count($split) % 2 == 0) {

        $leftStone = "";
        $rightStone = "";
        for ($i = 0; $i < count($split) / 2; $i++) {
            $leftStone .= $split[$i];
        }

        for ($i = count($split) / 2; $i < count($split); $i++) {
            $rightStone .= $split[$i];
        }

        return [(int)$leftStone, (int)$rightStone];
    }

    return $stone * 2024;
}

// Number of blinks
function blink($stones, $iterations) {
    $stoneCounts = array_count_values($stones);

    for ($i = 0; $i < $iterations; $i++) {
        $newCounts = [];
        foreach ($stoneCounts as $stone => $count) {
            $result = changeStoneAtBlink($stone);
            if (is_array($result)) {
                $newCounts[$result[0]] = ($newCounts[$result[0]] ?? 0) + $count;
                $newCounts[$result[1]] = ($newCounts[$result[1]] ?? 0) + $count;
            } else {
                $newCounts[$result] = ($newCounts[$result] ?? 0) + $count;
            }
        }
        $stoneCounts = $newCounts;
    }

    return $stoneCounts;
}

$stones = explode(" ", file($filePath, FILE_IGNORE_NEW_LINES)[0]);

$stoneCounts = blink($stones, 75);

echo array_sum($stoneCounts) . PHP_EOL;

