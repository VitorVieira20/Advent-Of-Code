<?php

$filePath = "11/input.txt";
$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$index = 0;
$monkeys = [];

foreach ($lines as $line) {
    if (trim($line) == "") {
        $index++;
    } elseif (str_starts_with(trim($line), "S")) {
        $items = explode(", ", explode(": ", trim($line))[1]);
        $monkeys[$index]["I"] = $items;
    } elseif (str_starts_with(trim($line), "O")) {
        [$signal, $amount] = explode(" ", explode("old ", explode(": ", trim($line))[1])[1]);
        $monkeys[$index]["O"][] = $signal;
        $monkeys[$index]["O"][] = $amount;
    } elseif (str_starts_with(trim($line), "T")) {
        $number = explode("by ", trim($line))[1];
        $monkeys[$index]["T"] = $number;
    } elseif (str_starts_with(trim($line), "If true")) {
        $number = explode("monkey ", trim($line))[1];
        $monkeys[$index]["C"][0] = $number;
    } elseif (str_starts_with(trim($line), "If false")) {
        $number = explode("monkey ", trim($line))[1];
        $monkeys[$index]["C"][1] = $number;
    }

    $monkeys[$index]["inspect_count"] = 0;
}

$commonModule = 1;
foreach ($monkeys as $monkey) {
    $commonModule *= $monkey["T"];
}

for ($round = 0; $round < 10000; $round++) {
    foreach ($monkeys as $j => &$monkey) {
        $items = $monkey["I"];
        $monkey["I"] = [];

        foreach ($items as $item) {
            $monkey["inspect_count"]++;

            if ($monkey["O"][0] == "+") {
                if ($monkey["O"][1] == "old") {
                    $item = $item + $item;
                } else {
                    $item = $item + (int)$monkey["O"][1];
                }
            } else {
                if ($monkey["O"][1] == "old") {
                    $item = $item * $item;
                } else {
                    $item = $item * (int)$monkey["O"][1];
                }
            }

            $item %= $commonModule;

            if ($item % (int)$monkey["T"] === 0) {
                $targetMonkey = (int)$monkey["C"][0];
            } else {
                $targetMonkey = (int)$monkey["C"][1];
            }

            $monkeys[$targetMonkey]["I"][] = $item;
        }
    }
}

$inspectionCounts = array_column($monkeys, "inspect_count");
arsort($inspectionCounts);
$topTwo = array_slice($inspectionCounts, 0, 2);

$monkeyBusinessLevel = $topTwo[0] * $topTwo[1];

echo $monkeyBusinessLevel . PHP_EOL;
