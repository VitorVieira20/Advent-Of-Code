<?php

// Based on Josepheus Problem
function findLastElf($numElves) {
    $elves = range(1, $numElves);

    while (count($elves) > 1) {
        $nextRound = [];
        for ($i = 0; $i < count($elves); $i++) {
            if (($i + 1) % 2 == 0) {
                continue;
            }
            $nextRound[] = $elves[$i];
        }

        if (count($elves) % 2 != 0) {
            array_unshift($nextRound, array_pop($nextRound));
        }

        $elves = $nextRound;
    }

    return $elves[0];
}

$numElves = 3012210;
echo findLastElf($numElves) . PHP_EOL;
