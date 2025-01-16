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
        $monkeys[$index]["I"] = array_map('intval', $items);
    } elseif (str_starts_with(trim($line), "O")) {
        [$signal, $amount] = explode(" ", explode("old ", explode(": ", trim($line))[1])[1]);
        $monkeys[$index]["O"] = [$signal, $amount];
    } elseif (str_starts_with(trim($line), "T")) {
        $number = explode("by ", trim($line))[1];
        $monkeys[$index]["T"] = (int)$number;
    } elseif (str_starts_with(trim($line), "If true")) {
        $number = explode("monkey ", trim($line))[1];
        $monkeys[$index]["C"][0] = (int)$number;
    } elseif (str_starts_with(trim($line), "If false")) {
        $number = explode("monkey ", trim($line))[1];
        $monkeys[$index]["C"][1] = (int)$number;
    }

    $monkeys[$index]["inspect_count"] = 0;
}

for ($i = 0; $i < 20; $i++) {
    for ($j = 0; $j < count($monkeys); $j++) {
        $items = $monkeys[$j]["I"];
        foreach ($items as $item) {
            $monkeys[$j]["inspect_count"]++;

            if ($monkeys[$j]["O"][0] == "+") {
                $item += ($monkeys[$j]["O"][1] == "old") ? $item : (int)$monkeys[$j]["O"][1];
            } else {
                $item *= ($monkeys[$j]["O"][1] == "old") ? $item : (int)$monkeys[$j]["O"][1];
            }

            $item = floor($item / 3);

            if ($item % $monkeys[$j]["T"] === 0) {
                $idx = $monkeys[$j]["C"][0];
            } else {
                $idx = $monkeys[$j]["C"][1];
            }

            $monkeys[$idx]["I"][] = $item;
        }

        $monkeys[$j]["I"] = [];
    }
}

$inspects = [];
foreach ($monkeys as $monkey) {
    $inspects[] = $monkey["inspect_count"];
}

rsort($inspects);

echo $inspects[0] * $inspects[1] . PHP_EOL;
