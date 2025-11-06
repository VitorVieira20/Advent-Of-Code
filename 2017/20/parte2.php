<?php

$filePath = "20/input.txt";

$lines = file($filePath, FILE_IGNORE_NEW_LINES);

$particles = [];

foreach ($lines as $line) {
    [$p, $v, $a] = explode(', ', $line);

    $p = str_replace('p=<', '', $p);
    $p = str_replace('>', '', $p);
    $p = explode(',', $p);

    $v = str_replace('v=<', '', $v);
    $v = str_replace('>', '', $v);
    $v = explode(',', $v);

    $a = str_replace('a=<', '', $a);
    $a = str_replace('>', '', $a);
    $a = explode(',', $a);

    $particles[] = [
        "position" => [
            "x" => (int)$p[0],
            "y" => (int)$p[1],
            "z" => (int)$p[2],
        ],
        "velocity" => [
            "x" => (int)$v[0],
            "y" => (int)$v[1],
            "z" => (int)$v[2],
        ],
        "acceleration" => [
            "x" => (int)$a[0],
            "y" => (int)$a[1],
            "z" => (int)$a[2],
        ],
    ];
}

function distance($particle)
{
    return abs($particle["position"]["x"]) + abs($particle["position"]["y"]) + abs($particle["position"]["z"]);
}

function states($step, $particles)
{
    $states = [];
    foreach ($particles as $particle) {
        $position = [
            "x" => $particle["position"]["x"] + $step * $particle["velocity"]["x"] + ($step * ($step + 1) / 2) * $particle["acceleration"]["x"],
            "y" => $particle["position"]["y"] + $step * $particle["velocity"]["y"] + ($step * ($step + 1) / 2) * $particle["acceleration"]["y"],
            "z" => $particle["position"]["z"] + $step * $particle["velocity"]["z"] + ($step * ($step + 1) / 2) * $particle["acceleration"]["z"],
        ];
        $states[] = $position;
    }
    return $states;
}


for ($step = 0; $step < 1000; $step++) {
    $state = states($step, $particles);
    $positions = [];
    $duplicates = [];

    foreach ($state as $index => $particle) {
        $posKey = implode(",", $particle);
        if (isset($positions[$posKey])) {
            $duplicates[] = $positions[$posKey];
            $duplicates[] = $index;
        } else {
            $positions[$posKey] = $index;
        }
    }

    $toRemove = array_unique($duplicates);
    foreach ($toRemove as $index) {
        unset($particles[$index]);
    }

    $particles = array_values($particles);
}

echo count($particles) . PHP_EOL;