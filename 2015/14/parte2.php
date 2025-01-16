<?php

$filePath = "14/input.txt";
$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$reindeers = [];

foreach ($lines as $index => $line) {
    preg_match('/(\w+) can fly (\d+) km\/s for (\d+) seconds, but then must rest for (\d+) seconds/', $line, $matches);

    $reindeers[$index] = [
        "name" => $matches[1],
        "velocity" => (int)$matches[2],
        "time" => (int)$matches[3],
        "rest" => (int)$matches[4],
        "points" => 0
    ];
}

function distance(array $reindeer, $totalTime = 2503) {
    $t = 0;
    $distance = 0;

    while ($t < $totalTime) {
        $flyTime = min($reindeer["time"], $totalTime - $t);
        $distance += $flyTime * $reindeer["velocity"];
        $t += $flyTime;

        if ($t < $totalTime) {
            $restTime = min($reindeer["rest"], $totalTime - $t);
            $t += $restTime;
        }
    }

    return $distance;
}

function updatePoints(&$reindeers, $totalTime = 2503) {
    for ($time = 1; $time <= $totalTime; $time++) {
        $maxDistance = 0;
        $leadingReindeers = [];

        foreach ($reindeers as &$reindeer) {
            $reindeer["distance"] = distance($reindeer, $time);
            $maxDistance = max($maxDistance, $reindeer["distance"]);
        }

        foreach ($reindeers as &$reindeer) {
            if ($reindeer["distance"] === $maxDistance) {
                $reindeer["points"]++;
            }
        }
    }
}

updatePoints($reindeers);

$maxPoints = 0;
foreach ($reindeers as $reindeer) {
    $maxPoints = max($maxPoints, $reindeer["points"]);
}

echo $maxPoints . PHP_EOL;
