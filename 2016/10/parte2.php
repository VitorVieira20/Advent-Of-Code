<?php

$filePath = "10/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$target = [61, 17];

$instructions = [
    "initial" => [],
    "compare" => []
];

foreach ($lines as $line) {
    if (preg_match('/value (\d+) goes to bot (\d+)/', $line, $matches)) {
        $instructions["initial"][] = [(int)$matches[1], (int)$matches[2]];
    } elseif (preg_match('/bot (\d+) gives low to (.*?) (\d+) and high to (.*?) (\d+)/', $line, $matches)) {
        $bot = (int)$matches[1];
        $instructions["compare"][$bot] = [
            "low" => [$matches[2], (int)$matches[3]],
            "high" => [$matches[4], (int)$matches[5]]
        ];
    }
}

$robots = [];
$outputs = [];

foreach ($instructions["initial"] as [$value, $bot]) {
    $robots[$bot][] = $value;
}

function moveValues($bot, &$robots, &$outputs, $instructions) {
    if (!isset($robots[$bot]) || count($robots[$bot]) < 2) {
        return;
    }

    sort($robots[$bot]);
    [$lowValue, $highValue] = $robots[$bot];
    unset($robots[$bot]);

    [$lowType, $lowId] = $instructions["compare"][$bot]["low"];
    if ($lowType === "bot") {
        $robots[$lowId][] = $lowValue;
    } else {
        $outputs[$lowId] = $lowValue;
    }

    [$highType, $highId] = $instructions["compare"][$bot]["high"];
    if ($highType === "bot") {
        $robots[$highId][] = $highValue;
    } else {
        $outputs[$highId] = $highValue;
    }
}

while (true) {
    foreach (array_keys($instructions["compare"]) as $bot) {
        if (isset($robots[$bot]) && count($robots[$bot]) == 2) {
            moveValues($bot, $robots, $outputs, $instructions);
        }
    }

    if (isset($outputs[0], $outputs[1], $outputs[2])) {
        $product = $outputs[0] * $outputs[1] * $outputs[2];
        echo $product . PHP_EOL;
        exit;
    }
}
